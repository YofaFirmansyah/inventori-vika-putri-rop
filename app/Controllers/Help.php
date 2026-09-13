<?php

namespace App\Controllers;

use App\Models\InboxBantuanModel;

class Help extends BaseController
{
    /**
     * Public endpoint — no auth required.
     * Saves help request to inbox_bantuan table.
     */
    public function submit()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama'            => 'required|max_length[100]',
            'email_whatsapp'  => 'required|max_length[100]',
            'pesan'           => 'required',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->with('error', 'Semua field wajib diisi.');
        }

        $model = new InboxBantuanModel();
        $model->insert([
            'nama'            => $this->request->getPost('nama'),
            'email_whatsapp'  => $this->request->getPost('email_whatsapp'),
            'pesan'           => $this->request->getPost('pesan'),
            'status'          => 'unread',
            'created_at'      => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/login')->with('success', 'Pesan Anda berhasil dikirim! Admin akan segera menghubungi Anda.');
    }
}
