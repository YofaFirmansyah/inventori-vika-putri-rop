<?php

namespace App\Controllers;

use App\Models\BahanBakuModel;
use App\Models\ActivityLogModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Laporan extends BaseController
{
    // ======================== VIEWS ========================

    public function stok()
    {
        $bahanBakuModel = new BahanBakuModel();
        $data = [
            'title' => 'Laporan Stok Bahan Baku',
            'items' => $bahanBakuModel->getAllWithROP()
        ];
        return view('laporan/stok', $data);
    }

    public function transaksi()
    {
        $db = \Config\Database::connect();
        
        $tglMulai = $this->request->getGet('tanggal_mulai');
        $tglSelesai = $this->request->getGet('tanggal_selesai');
        $bbId = $this->request->getGet('bahan_baku_id');
        $tipe = $this->request->getGet('tipe');

        // Query Base Masuk
        $qMasuk = "SELECT sm.tanggal, sm.no_transaksi, b.nama_barang, b.satuan, 'Masuk' AS tipe, sm.jumlah, s.nama_supplier AS pihak, u.username
                   FROM stok_masuk sm
                   JOIN bahan_baku b ON sm.bahan_baku_id = b.id
                   LEFT JOIN supplier s ON sm.supplier_id = s.id
                   LEFT JOIN users u ON sm.user_id = u.id";
        
        $whereMasuk = [];
        if (!empty($tglMulai)) $whereMasuk[] = "sm.tanggal >= ".$db->escape($tglMulai);
        if (!empty($tglSelesai)) $whereMasuk[] = "sm.tanggal <= ".$db->escape($tglSelesai);
        if (!empty($bbId)) $whereMasuk[] = "sm.bahan_baku_id = ".$db->escape($bbId);
        
        if (!empty($whereMasuk)) {
            $qMasuk .= " WHERE " . implode(" AND ", $whereMasuk);
        }

        // Query Base Keluar
        $qKeluar = "SELECT sk.tanggal, sk.no_transaksi, b.nama_barang, b.satuan, 'Keluar' AS tipe, sk.jumlah, 'Divisi Produksi' AS pihak, u.username
                    FROM stok_keluar sk
                    JOIN bahan_baku b ON sk.bahan_baku_id = b.id
                    LEFT JOIN users u ON sk.user_id = u.id";
        
        $whereKeluar = [];
        if (!empty($tglMulai)) $whereKeluar[] = "sk.tanggal >= ".$db->escape($tglMulai);
        if (!empty($tglSelesai)) $whereKeluar[] = "sk.tanggal <= ".$db->escape($tglSelesai);
        if (!empty($bbId)) $whereKeluar[] = "sk.bahan_baku_id = ".$db->escape($bbId);

        if (!empty($whereKeluar)) {
            $qKeluar .= " WHERE " . implode(" AND ", $whereKeluar);
        }

        // Combine
        $finalQuery = "";
        if ($tipe === 'Masuk') {
            $finalQuery = $qMasuk . " ORDER BY tanggal DESC";
        } elseif ($tipe === 'Keluar') {
            $finalQuery = $qKeluar . " ORDER BY tanggal DESC";
        } else {
            $finalQuery = "($qMasuk) UNION ALL ($qKeluar) ORDER BY tanggal DESC";
        }

        $transaksi = $db->query($finalQuery)->getResult();
        
        $bahanBakuModel = new BahanBakuModel();

        $data = [
            'title'     => 'Laporan Transaksi',
            'transaksi' => $transaksi,
            'bahan_baku' => $bahanBakuModel->findAll(),
            // Pass filters back to view
            'filter_tgl_mulai' => $tglMulai,
            'filter_tgl_selesai' => $tglSelesai,
            'filter_bb' => $bbId,
            'filter_tipe' => $tipe
        ];
        return view('laporan/transaksi', $data);
    }

    public function aktivitas()
    {
        $logModel = new ActivityLogModel();
        $data = [
            'title' => 'Riwayat Aktivitas',
            'logs'  => $logModel->getLogsWithUser()
        ];
        return view('laporan/aktivitas', $data);
    }

    // ======================== CETAK (PRINT) ========================

    public function cetakStok()
    {
        $bahanBakuModel = new BahanBakuModel();
        $data = [
            'title'       => 'Cetak Laporan Stok',
            'reportTitle' => 'LAPORAN INVENTORI BAHAN BAKU',
            'periode'     => 'Semua Periode (s.d. ' . date('d F Y') . ')',
            'items'       => $bahanBakuModel->getAllWithROP()
        ];
        return view('laporan/cetak_stok', $data);
    }

    public function cetakPemakaian()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('transaksi_stok');
        $builder->select('transaksi_stok.*, bahan_baku.nama_barang, bahan_baku.satuan');
        $builder->join('bahan_baku', 'bahan_baku.id = transaksi_stok.bahan_baku_id');
        $builder->where('jenis_transaksi', 'pemakaian_produksi');
        $builder->orderBy('tanggal', 'DESC');

        $data = [
            'title'       => 'Cetak Laporan Pemakaian',
            'reportTitle' => 'LAPORAN PENGGUNAAN PRODUKSI',
            'periode'     => 'Semua Periode (s.d. ' . date('d F Y') . ')',
            'transaksi'   => $builder->get()->getResult()
        ];
        return view('laporan/cetak_pemakaian', $data);
    }

    public function cetakPembelian()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('transaksi_stok');
        $builder->select('transaksi_stok.*, bahan_baku.nama_barang, bahan_baku.satuan, supplier.nama_supplier as supplier_nama');
        $builder->join('bahan_baku', 'bahan_baku.id = transaksi_stok.bahan_baku_id');
        $builder->join('supplier', 'supplier.id = transaksi_stok.supplier_id', 'left');
        $builder->where('jenis_transaksi', 'pembelian');
        $builder->orderBy('tanggal', 'DESC');

        $data = [
            'title'       => 'Cetak Laporan Pembelian',
            'reportTitle' => 'LAPORAN PEMBELIAN BAHAN BAKU',
            'periode'     => 'Semua Periode (s.d. ' . date('d F Y') . ')',
            'transaksi'   => $builder->get()->getResult()
        ];
        return view('laporan/cetak_pembelian', $data);
    }

    // ======================== EXPORT EXCEL ========================

    public function excelStok()
    {
        $bahanBakuModel = new BahanBakuModel();
        $items = $bahanBakuModel->getAllWithROP();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Stok');

        // Header Kop
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'PT. VIKA PUTRI');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', 'LAPORAN INVENTORI BAHAN BAKU');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:H3');
        $sheet->setCellValue('A3', 'Tanggal Cetak: ' . date('d F Y, H:i') . ' WIB');
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Tabel
        $headers = ['No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Sisa Stok', 'Safety Stock', 'Batas ROP', 'Status'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '5', $header);
            $col++;
        }

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '343A40']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $sheet->getStyle('A5:H5')->applyFromArray($headerStyle);

        // Data
        $row = 6;
        $no = 1;
        foreach ($items as $item) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item->kode_barang);
            $sheet->setCellValue('C' . $row, $item->nama_barang);
            $sheet->setCellValue('D' . $row, ucfirst($item->kategori));
            $sheet->setCellValue('E' . $row, $item->stok_tersedia . ' ' . $item->satuan);
            $sheet->setCellValue('F' . $row, $item->safety_stock . ' ' . $item->satuan);
            $sheet->setCellValue('G' . $row, $item->rop . ' ' . $item->satuan);
            $sheet->setCellValue('H' . $row, $item->status);

            // Warnai status row
            if ($item->status === 'Kekurangan Stok') {
                $sheet->getStyle("A{$row}:H{$row}")->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED);
                $sheet->getStyle('H' . $row)->getFont()->setBold(true)->getColor()->setRGB('721C24');
            } elseif ($item->status === 'Warning') {
                $sheet->getStyle('H' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('FFF3CD');
            } else {
                $sheet->getStyle('H' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D4EDDA');
            }

            $row++;
        }

        // Border data
        $sheet->getStyle('A5:H' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        // Auto column width
        foreach (range('A', 'H') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        return $this->downloadExcel($spreadsheet, 'Laporan_Stok_BahanBaku_' . date('Ymd'));
    }

    public function excelPemakaian()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('transaksi_stok');
        $builder->select('transaksi_stok.*, bahan_baku.nama_barang, bahan_baku.satuan');
        $builder->join('bahan_baku', 'bahan_baku.id = transaksi_stok.bahan_baku_id');
        $builder->where('jenis_transaksi', 'pemakaian_produksi');
        $builder->orderBy('tanggal', 'DESC');
        $transaksi = $builder->get()->getResult();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Pemakaian');

        // Header Kop
        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue('A1', 'PT. VIKA PUTRI');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:F2');
        $sheet->setCellValue('A2', 'LAPORAN PENGGUNAAN PRODUKSI');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:F3');
        $sheet->setCellValue('A3', 'Tanggal Cetak: ' . date('d F Y, H:i') . ' WIB');
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Tabel
        $headers = ['No', 'Tanggal', 'No. Transaksi', 'Nama Barang', 'Jumlah Pemakaian', 'Keterangan'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '5', $header);
            $col++;
        }

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '343A40']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $sheet->getStyle('A5:F5')->applyFromArray($headerStyle);

        // Data
        $row = 6;
        $no = 1;
        foreach ($transaksi as $tr) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, date('d/m/Y', strtotime($tr->tanggal)));
            $sheet->setCellValue('C' . $row, $tr->no_transaksi);
            $sheet->setCellValue('D' . $row, $tr->nama_barang);
            $sheet->setCellValue('E' . $row, $tr->jumlah . ' ' . $tr->satuan);
            $sheet->setCellValue('F' . $row, $tr->keterangan);
            $row++;
        }

        $sheet->getStyle('A5:F' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        foreach (range('A', 'F') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        return $this->downloadExcel($spreadsheet, 'Laporan_Pemakaian_Produksi_' . date('Ymd'));
    }

    public function excelPembelian()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('transaksi_stok');
        $builder->select('transaksi_stok.*, bahan_baku.nama_barang, bahan_baku.satuan, supplier.nama_supplier as supplier_nama');
        $builder->join('bahan_baku', 'bahan_baku.id = transaksi_stok.bahan_baku_id');
        $builder->join('supplier', 'supplier.id = transaksi_stok.supplier_id', 'left');
        $builder->where('jenis_transaksi', 'pembelian');
        $builder->orderBy('tanggal', 'DESC');
        $transaksi = $builder->get()->getResult();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Pembelian');

        // Header Kop
        $sheet->mergeCells('A1:G1');
        $sheet->setCellValue('A1', 'PT. VIKA PUTRI');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A2:G2');
        $sheet->setCellValue('A2', 'LAPORAN PEMBELIAN BAHAN BAKU');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->mergeCells('A3:G3');
        $sheet->setCellValue('A3', 'Tanggal Cetak: ' . date('d F Y, H:i') . ' WIB');
        $sheet->getStyle('A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Tabel
        $headers = ['No', 'Tanggal', 'No. Transaksi', 'Nama Barang', 'Supplier', 'Jumlah Pembelian', 'Keterangan'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '5', $header);
            $col++;
        }

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '343A40']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ];
        $sheet->getStyle('A5:G5')->applyFromArray($headerStyle);

        // Data
        $row = 6;
        $no = 1;
        foreach ($transaksi as $tr) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, date('d/m/Y', strtotime($tr->tanggal)));
            $sheet->setCellValue('C' . $row, $tr->no_transaksi);
            $sheet->setCellValue('D' . $row, $tr->nama_barang);
            $sheet->setCellValue('E' . $row, $tr->supplier_nama ?? '-');
            $sheet->setCellValue('F' . $row, $tr->jumlah . ' ' . $tr->satuan);
            $sheet->setCellValue('G' . $row, $tr->keterangan);
            $row++;
        }

        $sheet->getStyle('A5:G' . ($row - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        foreach (range('A', 'G') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        return $this->downloadExcel($spreadsheet, 'Laporan_Pembelian_BahanBaku_' . date('Ymd'));
    }

    // ======================== HELPER ========================

    private function downloadExcel(Spreadsheet $spreadsheet, string $filename)
    {
        $writer = new Xlsx($spreadsheet);

        $filePath = WRITEPATH . 'uploads/' . $filename . '.xlsx';
        $writer->save($filePath);

        return $this->response->download($filePath, null)->setFileName($filename . '.xlsx');
    }
}
