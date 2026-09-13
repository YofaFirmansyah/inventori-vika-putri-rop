<?php

namespace App\Controllers;

use App\Models\BahanBakuModel;

class BahanBaku extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new BahanBakuModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Bahan Baku',
            'items' => $this->model->getAllWithROP(),
            'suppliers' => (new \App\Models\SupplierModel())->findAll()
        ];
        return view('bahan_baku/index', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_barang'         => 'required|max_length[255]',
            'kategori'            => 'required|in_list[kain,benang,resleting,aksesoris]',
            'satuan'              => 'required|in_list[Meter,Roll,Pcs,Cones]',
            'stok_tersedia'       => 'required|numeric|greater_than_equal_to[0]',
            'rata_rata_pemakaian' => 'required|numeric|greater_than_equal_to[0]',
            'lead_time'           => 'required|integer|greater_than_equal_to[0]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $kategori = $this->request->getPost('kategori');
        $prefix = 'BB';
        if ($kategori == 'kain') $prefix = 'KN';
        elseif ($kategori == 'benang') $prefix = 'BN';
        elseif ($kategori == 'resleting') $prefix = 'RS';
        elseif ($kategori == 'aksesoris') $prefix = 'AK';

        $db = \Config\Database::connect();
        $lastItem = $db->table('bahan_baku')
                       ->select('kode_barang')
                       ->like('kode_barang', $prefix . '-', 'after')
                       ->orderBy('id', 'DESC')
                       ->get()->getRow();

        $urutan = 1;
        if ($lastItem) {
            $parts = explode('-', $lastItem->kode_barang);
            if (isset($parts[1])) {
                $urutan = (int)$parts[1] + 1;
            }
        }
        $kode_barang = $prefix . '-' . sprintf('%03d', $urutan);

        $rata_rata_pemakaian = $this->request->getPost('rata_rata_pemakaian');
        $lead_time = $this->request->getPost('lead_time');
        $safety_stock = $rata_rata_pemakaian * $lead_time;
        $stok_tersedia = $this->request->getPost('stok_tersedia');

        $this->model->insert([
            'kode_barang'         => $kode_barang,
            'nama_barang'         => $this->request->getPost('nama_barang'),
            'kategori'            => $kategori,
            'satuan'              => $this->request->getPost('satuan'),
            'stok_tersedia'       => $stok_tersedia,
            'rata_rata_pemakaian' => $rata_rata_pemakaian,
            'lead_time'           => $lead_time,
            'safety_stock'        => $safety_stock,
        ]);

        $bahanBakuId = $this->model->getInsertID();

        // [BUG FIX] Catat Stok Awal ke tabel stok_masuk agar history balance
        if ($stok_tersedia > 0) {
            $stokMasukModel = new \App\Models\StokMasukModel();
            $stokMasukModel->insert([
                'no_transaksi'    => 'SA-' . date('YmdHis'),
                'tanggal'         => date('Y-m-d'),
                'bahan_baku_id'   => $bahanBakuId,
                'supplier_id'     => null,
                'user_id'         => session()->get('id') ?? 1,
                'jumlah'          => $stok_tersedia,
                'keterangan'      => 'Stok Awal Sistem',
            ]);
        }

        // Activity Log
        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Tambah Bahan Baku: ' . $this->request->getPost('nama_barang'),
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/bahanbaku')->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_barang'         => 'required|max_length[255]',
            'kategori'            => 'required|in_list[kain,benang,resleting,aksesoris]',
            'satuan'              => 'required|in_list[Meter,Roll,Pcs,Cones]',
            'rata_rata_pemakaian' => 'required|numeric|greater_than_equal_to[0]',
            'lead_time'           => 'required|integer|greater_than_equal_to[0]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $rata_rata_pemakaian = $this->request->getPost('rata_rata_pemakaian');
        $lead_time = $this->request->getPost('lead_time');
        $safety_stock = $rata_rata_pemakaian * $lead_time;

        // [BUG FIX] Hapus 'stok_tersedia' dari update agar user tidak bisa memanipulasi stok manual. Stok hanya boleh berubah lewat transaksi.
        $this->model->update($id, [
            'nama_barang'         => $this->request->getPost('nama_barang'),
            'kategori'            => $this->request->getPost('kategori'),
            'satuan'              => $this->request->getPost('satuan'),
            'rata_rata_pemakaian' => $rata_rata_pemakaian,
            'lead_time'           => $lead_time,
            'safety_stock'        => $safety_stock,
        ]);

        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Edit Bahan Baku ID#' . $id . ': ' . $this->request->getPost('nama_barang'),
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/bahanbaku')->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function delete($id)
    {
        $item = $this->model->find($id);
        $this->model->delete($id);

        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Hapus Bahan Baku: ' . ($item ? $item->nama_barang : 'ID#' . $id),
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/bahanbaku')->with('success', 'Bahan baku berhasil dihapus.');
    }
}
