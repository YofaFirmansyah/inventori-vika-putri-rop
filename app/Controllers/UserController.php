<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Data User',
            'users' => $this->model->findAll()
        ];
        return view('users/index', $data);
    }

    public function update($id)
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[255]',
            'no_telp'  => 'permit_empty|max_length[20]',
            'role'     => 'required|in_list[admin_gudang,produksi,pemilik,supplier]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $updateData = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'no_telp'  => $this->request->getPost('no_telp'),
            'role'     => $this->request->getPost('role'),
        ];

        // Password Baru — only update if field is filled
        $newPassword = $this->request->getPost('password_baru');
        if (!empty($newPassword)) {
            $updateData['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $this->model->update($id, $updateData);

        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Edit User ID#' . $id . ': ' . $this->request->getPost('username'),
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/users')->with('success', 'Data User berhasil diperbarui!');
    }

    public function delete($id)
    {
        // Prevent deleting own account
        if ($id == session()->get('user_id')) {
            return redirect()->to('/users')->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        $user = $this->model->find($id);
        $this->model->delete($id);

        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Hapus User: ' . ($user ? $user->username : 'ID#' . $id),
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/users')->with('success', 'User berhasil dihapus.');
    }

    public function verify($id)
    {
        $user = $this->model->find($id);
        if (!$user) {
            return redirect()->back()->with('error', 'User tidak ditemukan.');
        }

        $newStatus = (isset($user->is_verified) && $user->is_verified == 1) ? 0 : 1;
        $this->model->update($id, ['is_verified' => $newStatus]);

        $db = \Config\Database::connect();
        $statusText = $newStatus == 1 ? 'Verifikasi' : 'Batal Verifikasi';
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('user_id') ?? 1,
            'aktivitas' => $statusText . ' Akun Supplier: ' . $user->username,
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/users')->with('success', 'Status verifikasi berhasil diubah.');
    }
}
