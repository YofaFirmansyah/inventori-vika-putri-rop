<?php

namespace App\Controllers;

use App\Models\UserModel;

class Profile extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $data = [
            'title' => 'Edit Profile',
            'user'  => $this->userModel->find($userId)
        ];
        return view('profile/index', $data);
    }

    public function update()
    {
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        $validation = \Config\Services::validation();
        $rules = [
            'username' => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[255]',
            'no_telp'  => 'permit_empty|max_length[20]',
            'foto_profile' => 'max_size[foto_profile,2048]|is_image[foto_profile]|mime_in[foto_profile,image/jpg,image/jpeg,image/png]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('error', implode('<br>', $validation->getErrors()));
        }

        $updateData = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'no_telp'  => $this->request->getPost('no_telp'),
        ];

        // Handle Photo Upload
        $fileFoto = $this->request->getFile('foto_profile');
        if ($fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $newName = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/profile', $newName);
            
            // Delete old photo if not default
            if ($user->foto_profile != 'default.png') {
                $oldPath = FCPATH . 'uploads/profile/' . $user->foto_profile;
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $updateData['foto_profile'] = $newName;
        }

        // Handle Password Update
        $newPassword = $this->request->getPost('password_baru');
        if (!empty($newPassword)) {
            $updateData['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $this->userModel->update($userId, $updateData);

        // If supplier, sync email and phone to supplier table
        if ($user->role === 'supplier' && !empty($user->supplier_id)) {
            $supplierModel = new \App\Models\SupplierModel();
            $supplierModel->update($user->supplier_id, [
                'email'    => $updateData['email'],
                'telepon'  => $updateData['no_telp'],
                'whatsapp' => $updateData['no_telp']
            ]);
        }

        // Update active session data so UI updates instantly
        session()->set([
            'username'     => $updateData['username'],
            'foto_profile' => $updateData['foto_profile'] ?? $user->foto_profile,
        ]);

        return redirect()->to('/profile')->with('success', 'Profile berhasil diperbarui!');
    }
}
