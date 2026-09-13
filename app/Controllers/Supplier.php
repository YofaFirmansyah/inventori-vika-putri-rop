<?php

namespace App\Controllers;

use App\Models\SupplierModel;

class Supplier extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new SupplierModel();
    }

    public function index()
    {
        $data = [
            'title'     => 'Kelola Supplier',
            'suppliers' => $this->model->findAll()
        ];
        return view('supplier/index', $data);
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_supplier'  => 'required|max_length[255]',
            'telepon'        => 'required|max_length[50]',
            'alamat'         => 'permit_empty',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $db = \Config\Database::connect();
        $lastSupplier = $db->table('supplier')
                           ->select('kode_supplier')
                           ->like('kode_supplier', 'SUP-', 'after')
                           ->orderBy('id', 'DESC')
                           ->get()->getRow();

        $urutan = 1;
        if ($lastSupplier) {
            $parts = explode('-', $lastSupplier->kode_supplier);
            if (isset($parts[1])) {
                $urutan = (int)$parts[1] + 1;
            }
        }
        $kode_supplier = 'SUP-' . sprintf('%03d', $urutan);

        $this->model->insert([
            'kode_supplier'  => $kode_supplier,
            'nama_supplier'  => $this->request->getPost('nama_supplier'),
            'alamat'         => $this->request->getPost('alamat'),
            'telepon'        => $this->request->getPost('telepon'),
            'whatsapp'       => $this->request->getPost('whatsapp'),
            'email'          => $this->request->getPost('email'),
        ]);

        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Tambah Supplier: ' . $this->request->getPost('nama_supplier'),
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_supplier'  => 'required|max_length[255]',
            'telepon'        => 'required|max_length[50]',
            'alamat'         => 'permit_empty',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $this->model->update($id, [
            'nama_supplier'  => $this->request->getPost('nama_supplier'),
            'alamat'         => $this->request->getPost('alamat'),
            'telepon'        => $this->request->getPost('telepon'),
            'whatsapp'       => $this->request->getPost('whatsapp'),
            'email'          => $this->request->getPost('email'),
        ]);

        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Edit Supplier ID#' . $id . ': ' . $this->request->getPost('nama_supplier'),
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Supplier berhasil diperbarui.');
    }

    public function delete($id)
    {
        $item = $this->model->find($id);
        $this->model->delete($id);

        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Hapus Supplier: ' . ($item ? $item->nama_supplier : 'ID#' . $id),
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Supplier berhasil dihapus.');
    }
}
