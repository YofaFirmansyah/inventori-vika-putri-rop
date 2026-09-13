<?php

namespace App\Controllers;

use Config\Database;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            if (session()->get('role') === 'supplier') {
                return redirect()->to('/supplier-portal/dashboard');
            }
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function process()
    {
        $db = Database::connect();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $db->table('users')->where('username', $username)->get()->getRow();

        if ($user) {
            if (password_verify((string)$password, $user->password)) {
                if (isset($user->is_verified) && $user->is_verified == 0) {
                    return redirect()->to('/login')->with('error', 'Akun Anda belum diverifikasi oleh admin. Silakan hubungi admin.');
                }
                
                $sessionData = [
                    'user_id'      => $user->id,
                    'username'     => $user->username,
                    'role'         => $user->role,
                    'foto_profile' => $user->foto_profile,
                    'logged_in'    => true
                ];

                if ($user->role === 'supplier') {
                    $sessionData['supplier_id'] = $user->supplier_id ?? null;
                    session()->set($sessionData);
                    return redirect()->to('/supplier-portal/dashboard');
                }

                session()->set($sessionData);
                return redirect()->to('/dashboard');
            } else {
                return redirect()->to('/login')->with('error', 'Password salah.');
            }
        } else {
            return redirect()->to('/login')->with('error', 'Username tidak ditemukan.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function registerSupplier()
    {
        if (session()->get('logged_in')) {
            if (session()->get('role') === 'supplier') {
                return redirect()->to('/supplier-portal/dashboard');
            }
            return redirect()->to('/dashboard');
        }
        return view('auth/register_supplier');
    }

    public function processRegisterSupplier()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_supplier'    => 'required',
            'alamat'           => 'required',
            'telepon'          => 'required',
            'whatsapp'         => 'required',
            'email_supplier'   => 'required|valid_email',
            'username'         => 'required|is_unique[users.username]|min_length[4]',
            'password'         => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $validation->getErrors()));
        }

        $db = Database::connect();
        
        // Generate kode_supplier
        $builder = $db->table('supplier');
        $builder->selectMax('kode_supplier');
        $query = $builder->get();
        $row = $query->getRow();
        $lastKode = $row->kode_supplier ?? 'SUP-000';
        $urutan = (int)substr($lastKode, 4, 3);
        $urutan++;
        $kodeSupplier = 'SUP-' . sprintf("%03s", $urutan);

        $db->transStart();
        
        $db->table('supplier')->insert([
            'kode_supplier' => $kodeSupplier,
            'nama_supplier' => $this->request->getPost('nama_supplier'),
            'alamat'        => $this->request->getPost('alamat'),
            'telepon'       => $this->request->getPost('telepon'),
            'whatsapp'      => $this->request->getPost('whatsapp'),
            'email'         => $this->request->getPost('email_supplier'),
            'created_at'    => date('Y-m-d H:i:s')
        ]);
        
        $supplierId = $db->insertID();
        
        $db->table('users')->insert([
            'username'    => $this->request->getPost('username'),
            'email'       => $this->request->getPost('email_supplier'),
            'password'    => password_hash((string)$this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'        => 'supplier',
            'supplier_id' => $supplierId,
            'is_verified' => 0,
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat pendaftaran.');
        }

        return redirect()->to('/login')->with('success', 'Pendaftaran berhasil! Akun Anda akan diverifikasi oleh admin sebelum dapat digunakan.');
    }
}
