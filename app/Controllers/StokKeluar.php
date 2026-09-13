<?php

namespace App\Controllers;

use App\Models\BahanBakuModel;
use App\Models\StokKeluarModel;

class StokKeluar extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('stok_keluar');
        $builder->select('stok_keluar.*, bahan_baku.nama_barang, bahan_baku.satuan, users.username');
        $builder->join('bahan_baku', 'bahan_baku.id = stok_keluar.bahan_baku_id');
        $builder->join('users', 'users.id = stok_keluar.user_id', 'left');
        $builder->orderBy('tanggal', 'DESC');
        
        $data = [
            'title' => 'Stok Keluar',
            'transaksi' => $builder->get()->getResult()
        ];
        return view('stok_keluar/index', $data);
    }

    public function create()
    {
        $bbModel = new BahanBakuModel();
        $data = [
            'title' => 'Input Pemakaian',
            'bahan_baku' => $bbModel->getAllWithROP()
        ];
        return view('stok_keluar/create', $data);
    }

    public function store()
    {
        $session = session();
        $transaksiModel = new StokKeluarModel();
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

        $bahanBakuId = (int) $this->request->getPost('bahan_baku_id');
        $jumlah = (float) $this->request->getPost('jumlah');
        
        // Cek stok valid
        $itemBb = $bahanBakuModel->find($bahanBakuId);
        if ((float) $itemBb->stok_tersedia < $jumlah) {
            return redirect()->back()->with('error', 'Stok tidak mencukupi untuk pemakaian ini!');
        }

        // Insert Transaksi
        $dataTrx = [
            'no_transaksi' => $this->request->getPost('no_transaksi'),
            'tanggal' => $this->request->getPost('tanggal'),
            'bahan_baku_id' => $bahanBakuId,
            'user_id' => $session->get('user_id'),
            'jumlah' => $jumlah,
            'keterangan' => $this->request->getPost('keterangan'),
        ];
        $transaksiModel->insert($dataTrx);

        // Update Stok (cast to float for arithmetic precision)
        $sisa = (float) $itemBb->stok_tersedia - $jumlah;
        $bahanBakuModel->update($bahanBakuId, ['stok_tersedia' => $sisa]);

        log_message('info', "[StokKeluar] Stok '{$itemBb->nama_barang}' dikurangi {$jumlah}, sisa: {$sisa}");

        // Insert Activity Log
        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id' => $session->get('id') ?? 1,
            'aktivitas' => 'Input Pemakaian Produksi: ' . $dataTrx['no_transaksi'],
            'tanggal' => date('Y-m-d H:i:s')
        ]);

        // ROP Check & Email Notification
        $rop = ((float) $itemBb->rata_rata_pemakaian * (int) $itemBb->lead_time) + (float) $itemBb->safety_stock;
        
        if ($sisa <= $rop) {
            log_message('warning', "[StokKeluar] ALERT: '{$itemBb->nama_barang}' sisa={$sisa} <= ROP={$rop}. Triggering notification...");
            
            // Trigger Email & WhatsApp notification via StockNotifier
            $notifier = new \App\Libraries\StockNotifier();
            $notifier->checkAndNotify($bahanBakuId);

            return redirect()->to('/stokkeluar')->with('success', '<b>Transaksi Berhasil!</b><br>⚠️ WARNING: Stok <b>' . $itemBb->nama_barang . '</b> mencapai batas ROP (' . $sisa . ' ' . $itemBb->satuan . ' ≤ ' . $rop . ' ' . $itemBb->satuan . '). Email notifikasi sudah dikirim ke Owner & Purchasing!');
        }

        return redirect()->to('/stokkeluar')->with('success', 'Transaksi pemakaian berhasil direkam.');
    }

    public function show($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('stok_keluar');
        $builder->select('stok_keluar.*, bahan_baku.nama_barang, bahan_baku.satuan, users.username');
        $builder->join('bahan_baku', 'bahan_baku.id = stok_keluar.bahan_baku_id');
        $builder->join('users', 'users.id = stok_keluar.user_id', 'left');
        $builder->where('stok_keluar.id', $id);
        
        $item = $builder->get()->getRow();
        if (!$item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title' => 'Detail Stok Keluar',
            'item' => $item
        ];
        return view('stok_keluar/show', $data);
    }
}
