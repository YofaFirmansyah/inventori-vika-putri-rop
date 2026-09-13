<?php

namespace App\Controllers;

use App\Models\SettingModel;
use App\Libraries\WhatsAppService;

class TestWa extends BaseController
{
    public function index()
    {
        echo '<h3>🔍 WhatsApp (Fonnte) Diagnostic</h3>';
        echo '<p><b>cURL loaded:</b> ' . (extension_loaded('curl') ? '✅ Yes' : '❌ No — REQUIRED!') . '</p>';

        // Ambil nomor dari settings
        $targetWA = SettingModel::getValue('target_whatsapp', '');
        echo '<p><b>target_whatsapp dari settings:</b> ' . ($targetWA ?: '<span style="color:red;">KOSONG!</span>') . '</p>';
        echo '<hr>';

        if (empty($targetWA)) {
            echo '<h2 style="color:red;">❌ Gagal: target_whatsapp belum diisi di menu Pengaturan Notifikasi!</h2>';
            return;
        }

        // Kirim pesan percobaan
        $wa = new WhatsAppService();
        $result = $wa->sendMessage(
            $targetWA,
            "Halo, ini pesan percobaan dari Sistem Inventori Vika Putri.\n\n✅ Jika Anda menerima pesan ini, integrasi WhatsApp API (Fonnte) berhasil!\n\n_Dikirim pada: " . date('d F Y, H:i:s') . " WIB_"
        );

        echo '<h3>📤 Hasil Pengiriman:</h3>';
        echo '<p><b>Target:</b> ' . $targetWA . '</p>';
        echo '<p><b>HTTP Code:</b> ' . $result['http_code'] . '</p>';
        echo '<p><b>Success:</b> ' . ($result['success'] ? '✅ Yes' : '❌ No') . '</p>';
        echo '<p><b>Response:</b></p>';
        echo '<pre>' . htmlspecialchars($result['response']) . '</pre>';

        if ($result['success']) {
            echo '<h2 style="color:green;">✅ Pesan WhatsApp berhasil dikirim! Cek HP Anda.</h2>';
        } else {
            echo '<h2 style="color:red;">❌ Gagal mengirim. Periksa API Token Fonnte dan nomor tujuan.</h2>';
        }
    }
}
