<?php

namespace App\Controllers;

use App\Models\PurchaseOrderModel;
use App\Models\BahanBakuModel;
use App\Models\SupplierModel;
use App\Models\StokMasukModel;

class PurchaseOrder extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new PurchaseOrderModel();
    }

    public function index()
    {
        $status = $this->request->getGet('status');
        $filters = [];
        if ($status && $status !== 'All') {
            $filters['status'] = strtolower($status);
        }

        $data = [
            'title' => 'Purchase Order',
            'items' => $this->model->getWithRelations($filters),
            'status_filter' => $status ?? 'All'
        ];
        return view('purchase_order/index', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'bahan_baku_id' => 'required',
            'supplier_id'   => 'required',
            'jumlah'        => 'required|numeric|greater_than[0]',
            'catatan_admin' => 'permit_empty',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $bahanBakuModel = new BahanBakuModel();
        $bahanBaku = $bahanBakuModel->find($this->request->getPost('bahan_baku_id'));
        if (!$bahanBaku) {
            return redirect()->back()->with('error', 'Bahan baku tidak ditemukan.');
        }

        $no_po = $this->model->generateNoPO();
        $jumlah = $this->request->getPost('jumlah');

        $this->model->insert([
            'no_po'            => $no_po,
            'tanggal'          => date('Y-m-d'),
            'bahan_baku_id'    => $this->request->getPost('bahan_baku_id'),
            'supplier_id'      => $this->request->getPost('supplier_id'),
            'user_id'          => session()->get('id') ?? 1,
            'jumlah'           => $jumlah,
            'satuan'           => $bahanBaku->satuan,
            'status'           => 'pending',
            'catatan_admin'    => $this->request->getPost('catatan_admin'),
        ]);

        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Membuat PO: ' . $no_po,
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/purchaseorder')->with('success', 'Purchase Order berhasil dibuat.');
    }

    public function show($id)
    {
        $po = $this->model->getDetail($id);
        if (!$po) {
            return redirect()->to('/purchaseorder')->with('error', 'PO tidak ditemukan.');
        }

        $data = [
            'title' => 'Detail PO',
            'po'    => $po
        ];
        return view('purchase_order/show', $data);
    }

    public function waRedirect($id)
    {
        $po = $this->model->getDetail($id);
        if (!$po) {
            return redirect()->to('/purchaseorder')->with('error', 'PO tidak ditemukan.');
        }

        $tanggal = date('d/m/Y', strtotime($po->tanggal));
        
        $message = "*📋 PURCHASE ORDER - PT VIKA PUTRI*\n";
        $message .= "No. PO: {$po->no_po}\n";
        $message .= "Tanggal: {$tanggal}\n\n";
        $message .= "*Bahan Baku:* {$po->nama_barang} ({$po->kode_barang})\n";
        $message .= "*Jumlah Pesanan:* {$po->jumlah} {$po->satuan_barang}\n";
        
        if (!empty($po->catatan_admin)) {
            $message .= "\n*Catatan:*\n{$po->catatan_admin}\n";
        }
        
        $message .= "\nMohon konfirmasi penerimaan PO ini.\nTerima kasih.\n_Sistem Inventori PT Vika Putri_";

        $phone = $po->supplier_wa;
        if (empty($phone)) {
            return redirect()->back()->with('error', 'Nomor WhatsApp supplier tidak tersedia.');
        }

        // Normalize phone: remove leading 0 and non-numeric chars
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        $url = "https://wa.me/{$phone}?text=" . urlencode($message);
        return redirect()->to($url);
    }

    public function markSelesai($id)
    {
        $po = $this->model->find($id);
        if (!$po) {
            return redirect()->to('/purchaseorder')->with('error', 'PO tidak ditemukan.');
        }

        if ($po->status !== 'dikirim') {
            return redirect()->back()->with('error', 'Hanya PO dengan status dikirim yang dapat diselesaikan.');
        }

        $this->model->update($id, ['status' => 'selesai']);

        // Update stok bahan baku
        $bahanBakuModel = new BahanBakuModel();
        $bahanBaku = $bahanBakuModel->find($po->bahan_baku_id);
        if ($bahanBaku) {
            $newStok = $bahanBaku->stok_tersedia + $po->jumlah;
            $bahanBakuModel->update($bahanBaku->id, ['stok_tersedia' => $newStok]);
        }

        // Record stok_masuk
        $stokMasukModel = new StokMasukModel();
        $stokMasukModel->insert([
            'no_transaksi'  => 'TRX-' . date('YmdHis'),
            'tanggal'       => date('Y-m-d'),
            'bahan_baku_id' => $po->bahan_baku_id,
            'supplier_id'   => $po->supplier_id,
            'user_id'       => session()->get('id') ?? 1,
            'jumlah'        => $po->jumlah,
            'keterangan'    => 'Penerimaan dari PO: ' . $po->no_po . (empty($po->no_resi) ? '' : ' (Resi: ' . $po->no_resi . ')'),
        ]);

        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Menyelesaikan PO dan menambah stok: ' . $po->no_po,
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'PO berhasil diselesaikan dan stok telah ditambahkan.');
    }
}
