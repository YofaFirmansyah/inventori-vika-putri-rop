<?php

namespace App\Controllers;

use App\Models\SettingModel;

class Pengaturan extends BaseController
{
    public function notifikasi()
    {
        $data = [
            'title'            => 'Pengaturan Notifikasi',
            'target_email'     => SettingModel::getValue('target_email'),
            'target_whatsapp'  => SettingModel::getValue('target_whatsapp'),
            'sender_name'      => SettingModel::getValue('sender_name'),
        ];

        return view('pengaturan/notifikasi', $data);
    }

    public function saveNotifikasi()
    {
        SettingModel::setValue('target_email', $this->request->getPost('target_email'));
        SettingModel::setValue('target_whatsapp', $this->request->getPost('target_whatsapp'));
        SettingModel::setValue('sender_name', $this->request->getPost('sender_name'));

        // Log activity
        $db = \Config\Database::connect();
        $db->table('activity_log')->insert([
            'user_id'   => session()->get('id') ?? 1,
            'aktivitas' => 'Mengubah Pengaturan Notifikasi',
            'tanggal'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/pengaturan/notifikasi')->with('success', 'Pengaturan notifikasi berhasil disimpan.');
    }
}
