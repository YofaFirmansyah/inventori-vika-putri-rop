<?php

namespace App\Controllers;

use App\Models\BahanBakuModel;
use App\Models\SupplierModel;
use App\Models\StokMasukModel;

class StokMasuk extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('stok_masuk');
        $builder->select('stok_masuk.*, bahan_baku.nama_barang, bahan_baku.satuan, supplier.nama_supplier as supplier_nama, users.username');
        $builder->join('bahan_baku', 'bahan_baku.id = stok_masuk.bahan_baku_id');
        $builder->join('supplier', 'supplier.id = stok_masuk.supplier_id', 'left');
        $builder->join('users', 'users.id = stok_masuk.user_id', 'left');
        $builder->orderBy('tanggal', 'DESC');

        $data = [
            'title'     => 'Stok Masuk',
            'transaksi' => $builder->get()->getResult()
        ];
        return view('stok_masuk/index', $data);
    }

    public function create()
    {
        $bbModel       = new BahanBakuModel();
        $supplierModel = new SupplierModel();

        $data = [
            'title'      => 'Input Pembelian / Stok Masuk',
            'bahan_baku' => $bbModel->getAllWithROP(),
            'suppliers'  => $supplierModel->findAll()
        ];
        return view('stok_masuk/create', $data);
    }

    public function store()
    {
        $session        = session();
        $transaksiModel = new StokMasukModel();
        $bahanBakuModel = new BahanBakuModel();

        $validation = \Config\Services::validation();
        $validation->setRules([
            'keterangan' => [
                'rules'  => 'required',
                'errors' => [
                    'required' => 'Kolom keterangan wajib diisi.'
                ]
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('error', $validation->getError('keterangan'));
        }

        $bahanBakuId = $this->request->getPost('bahan_baku_id');
        $jumlah      = $this->request->getPost('jumlah');

        // Get current item
        $itemBb = $bahanBakuModel->find($bahanBakuId);

        // Insert Transaksi
        $dataTrx = [
            'no_transaksi'    => $this->request->getPost('no_transaksi'),
            'tanggal'         => $this->request->getPost('tanggal'),
            'bahan_baku_id'   => $bahanBakuId,
            'supplier_id'     => $this->request->getPost('supplier_id') ?: null,
            'user_id'         => $session->get('user_id'),
            'jumlah'          => $jumlah,
            'keterangan'      => $this->request->getPost('keterangan'),
        ];
        $transaksiModel->insert($dataTrx);

        // Update Stok (tambah)
        $stokBaru = $itemBb->stok_tersedia + $jumlah;
        $bahanBakuModel->update($bahanBakuId, ['stok_tersedia' => $stokBaru]);

        // Insert Activity Log
        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => $session->get('id') ?? 1,
            'aktivitas' => 'Input Pembelian/Stok Masuk: ' . $dataTrx['no_transaksi'] . ' (' . $itemBb->nama_barang . ' +' . $jumlah . ')',
            'tanggal'   => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/stokmasuk')->with('success', 'Transaksi pembelian berhasil disimpan. Stok <b>' . $itemBb->nama_barang . '</b> bertambah menjadi <b>' . $stokBaru . ' ' . $itemBb->satuan . '</b>.');
    }

    public function show($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('stok_masuk');
        $builder->select('stok_masuk.*, bahan_baku.nama_barang, bahan_baku.satuan, supplier.nama_supplier as supplier_nama, users.username');
        $builder->join('bahan_baku', 'bahan_baku.id = stok_masuk.bahan_baku_id');
        $builder->join('supplier', 'supplier.id = stok_masuk.supplier_id', 'left');
        $builder->join('users', 'users.id = stok_masuk.user_id', 'left');
        $builder->where('stok_masuk.id', $id);

        $item = $builder->get()->getRow();
        if (!$item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Detail Stok Masuk',
            'item'  => $item
        ];
        return view('stok_masuk/show', $data);
    }
}
