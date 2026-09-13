<?php

namespace App\Controllers;

use App\Models\BahanBakuModel;

class Home extends BaseController
{
    public function index()
    {
        $bahanBakuModel = new BahanBakuModel();

        // 1. Dapatkan ROP & Status Kekurangan Stok
        $items = $bahanBakuModel->getAllWithROP();
        
        $totalBahanBaku = count($items);
        $totalKekuranganStok = 0;
        
        $stokLabels = [];
        $stokData = [];
        $stokColors = [];
        
        $statusAman = 0;
        $statusWarning = 0;
        $statusKekuranganStok = 0;

        foreach ($items as $item) {
            $stokLabels[] = $item->nama_barang;
            $stokData[] = $item->stok_tersedia;
            $stokColors[] = ($item->status === 'Kekurangan Stok') ? '#dc3545' : '#007bff';

            if ($item->status === 'Kekurangan Stok') {
                $statusKekuranganStok++;
                $totalKekuranganStok++;
            } elseif ($item->status === 'Warning') {
                $statusWarning++;
            } else {
                $statusAman++;
            }
        }

        // 2. Transaksi Bulan Ini
        $db = \Config\Database::connect();
        $stokMasukBulanIni = $db->table('stok_masuk')
                                ->where('MONTH(tanggal)', date('m'))
                                ->where('YEAR(tanggal)', date('Y'))
                                ->countAllResults();

        $stokKeluarBulanIni = $db->table('stok_keluar')
                                ->where('MONTH(tanggal)', date('m'))
                                ->where('YEAR(tanggal)', date('Y'))
                                ->countAllResults();

        // 3. Tren Pemakaian Produksi 6 Bulan Terakhir
        $dateStart = date('Y-m-d', strtotime('-5 months', strtotime(date('Y-m-01'))));
        
        $trendsMasuk = $db->table('stok_masuk')
                          ->select('MONTH(tanggal) as bulan, YEAR(tanggal) as tahun, SUM(jumlah) as total')
                          ->where('tanggal >=', $dateStart)
                          ->groupBy('YEAR(tanggal), MONTH(tanggal)')
                          ->get()->getResult();

        $trendsKeluar = $db->table('stok_keluar')
                           ->select('MONTH(tanggal) as bulan, YEAR(tanggal) as tahun, SUM(jumlah) as total')
                           ->where('tanggal >=', $dateStart)
                           ->groupBy('YEAR(tanggal), MONTH(tanggal)')
                           ->get()->getResult();

        $trendLabels = [];
        $trendDataMasuk = [];
        $trendDataKeluar = [];
        
        // Generate list of last 6 months globally
        for ($i = 5; $i >= 0; $i--) {
            $trendLabels[] = date('M Y', strtotime("-$i months", strtotime(date('Y-m-01'))));
            $trendDataMasuk[date('n-Y', strtotime("-$i months", strtotime(date('Y-m-01'))))] = 0;
            $trendDataKeluar[date('n-Y', strtotime("-$i months", strtotime(date('Y-m-01'))))] = 0;
        }

        foreach ($trendsMasuk as $trend) {
            $key = $trend->bulan . '-' . $trend->tahun;
            if (isset($trendDataMasuk[$key])) {
                $trendDataMasuk[$key] = $trend->total;
            }
        }

        foreach ($trendsKeluar as $trend) {
            $key = $trend->bulan . '-' . $trend->tahun;
            if (isset($trendDataKeluar[$key])) {
                $trendDataKeluar[$key] = $trend->total;
            }
        }

        $data = [
            'title'              => 'Dashboard',
            'totalBahanBaku'     => $totalBahanBaku,
            'stokMasukBulanIni'  => $stokMasukBulanIni,
            'stokKeluarBulanIni' => $stokKeluarBulanIni,
            'totalKekuranganStok'=> $totalKekuranganStok,
            'stokLabels'         => json_encode($stokLabels),
            'stokData'           => json_encode($stokData),
            'stokColors'         => json_encode($stokColors),
            'statusData'         => json_encode([$statusAman, $statusWarning, $statusKekuranganStok]),
            'trendLabels'        => json_encode($trendLabels),
            'trendMasuk'         => json_encode(array_values($trendDataMasuk)),
            'trendKeluar'        => json_encode(array_values($trendDataKeluar))
        ];

        return view('dashboard/index', $data);
    }
}
