<?php

namespace App\Libraries;

use App\Models\BahanBakuModel;
use App\Models\SettingModel;

class StockNotifier
{
    public function checkAndNotify($bahanBakuId)
    {
        $model = new BahanBakuModel();
        $item = $model->find($bahanBakuId);
        
        if (!$item) {
            log_message('error', '[StockNotifier] Bahan Baku ID#' . $bahanBakuId . ' tidak ditemukan di database.');
            return;
        }

        // Cast to float/int to avoid string comparison bugs
        $stokSekarang = (float) $item->stok_tersedia;
        $d  = (float) $item->rata_rata_pemakaian;
        $L  = (int)   $item->lead_time;
        $SS = (float) $item->safety_stock;
        $rop = ($d * $L) + $SS;

        log_message('info', "[StockNotifier] Cek ROP untuk '{$item->nama_barang}': stok={$stokSekarang}, ROP={$rop} (d={$d}, L={$L}, SS={$SS})");

        if ($stokSekarang <= $rop) {
            log_message('warning', "[StockNotifier] KEKURANGAN STOK! '{$item->nama_barang}' stok ({$stokSekarang}) <= ROP ({$rop}). Mengirim notifikasi...");
            $this->sendEmailAlert($item, $rop, $stokSekarang);
            $this->sendWhatsAppAlert($item, $rop);
        } else {
            log_message('info', "[StockNotifier] '{$item->nama_barang}' stok AMAN ({$stokSekarang} > {$rop}). Tidak perlu notifikasi.");
        }
    }

    private function sendEmailAlert($item, $rop, $stokSekarang)
    {
        // Ambil target dari database settings
        $targetEmail = SettingModel::getValue('target_email', '');
        $senderName  = SettingModel::getValue('sender_name', 'Sistem Inventori PT Vika Putri');

        log_message('info', "[StockNotifier] target_email dari settings: '{$targetEmail}'");

        if (empty($targetEmail)) {
            log_message('error', '[StockNotifier] GAGAL: target_email kosong atau NULL di tabel settings! Email tidak dikirim.');
            return;
        }

        $email = \Config\Services::email();

        // Force Gmail SMTP config to bypass any .env caching
        $email->initialize([
            'protocol'    => 'smtp',
            'SMTPHost'    => 'smtp.gmail.com',
            'SMTPPort'    => 587,
            'SMTPUser'    => config('Email')->SMTPUser,
            'SMTPPass'    => config('Email')->SMTPPass,
            'SMTPCrypto'  => 'tls',
            'mailType'    => 'html',
            'SMTPTimeout' => 30,
            'newline'     => "\r\n",
            'CRLF'        => "\r\n",
        ]);

        $email->setFrom(config('Email')->fromEmail, $senderName);
        $email->setTo($targetEmail);
        $email->setSubject("⚠️ PERINGATAN STOK KEKURANGAN STOK: {$item->nama_barang} — Segera Reorder!");

        // Professional HTML email body
        $satuan = $item->satuan;
        $namaBarang = $item->nama_barang;
        $kategori = ucfirst($item->kategori ?? '-');
        $tanggal = date('d F Y, H:i');

        $message = '
        <div style="font-family: Arial, Helvetica, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden;">
            <!-- Header -->
            <div style="background: linear-gradient(135deg, #dc3545, #c82333); padding: 20px 30px; text-align: center;">
                <h1 style="color: #ffffff; margin: 0; font-size: 22px;">⚠️ PERINGATAN STOK KEKURANGAN STOK</h1>
                <p style="color: #f8d7da; margin: 5px 0 0; font-size: 13px;">Sistem Inventori PT. Vika Putri — Notifikasi Otomatis</p>
            </div>

            <!-- Body -->
            <div style="padding: 25px 30px; background: #ffffff;">
                <p style="font-size: 15px; color: #333;">Kepada Yth. <b>Owner & Tim Purchasing</b>,</p>
                <p style="font-size: 14px; color: #555; line-height: 1.6;">
                    Sistem inventori mendeteksi bahwa stok material berikut telah mencapai <b style="color: #dc3545;">titik KEKURANGAN STOK (Reorder Point)</b>. 
                    Mohon segera lakukan pemesanan ulang kepada supplier terkait untuk menghindari terhentinya proses produksi.
                </p>

                <!-- Data Table -->
                <table style="width: 100%; border-collapse: collapse; margin: 20px 0; font-size: 14px;">
                    <tr style="background: #f8f9fa;">
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; font-weight: bold; width: 40%; color: #495057;">Nama Material</td>
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; color: #333;"><b>' . esc($namaBarang) . '</b></td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; font-weight: bold; color: #495057;">Kategori</td>
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; color: #333;">' . esc($kategori) . '</td>
                    </tr>
                    <tr style="background: #fff3cd;">
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; font-weight: bold; color: #856404;">Stok Saat Ini</td>
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; color: #856404; font-weight: bold; font-size: 16px;">' . $stokSekarang . ' ' . esc($satuan) . '</td>
                    </tr>
                    <tr style="background: #f8d7da;">
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; font-weight: bold; color: #721c24;">Batas Minimum (ROP)</td>
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; color: #721c24; font-weight: bold; font-size: 16px;">' . $rop . ' ' . esc($satuan) . '</td>
                    </tr>
                    <tr>
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; font-weight: bold; color: #495057;">Rumus ROP</td>
                        <td style="padding: 10px 15px; border: 1px solid #dee2e6; color: #666;">(d × L) + SS = (' . (float)$item->rata_rata_pemakaian . ' × ' . (int)$item->lead_time . ') + ' . (float)$item->safety_stock . '</td>
                    </tr>
                </table>

                <!-- Call to Action -->
                <div style="background: #e8f5e9; border-left: 4px solid #28a745; padding: 15px 20px; margin: 20px 0; border-radius: 4px;">
                    <p style="margin: 0; font-size: 14px; color: #1b5e20;">
                        <b>🛒 Tindakan yang Diperlukan:</b><br>
                        Segera hubungi supplier dan buat <b>Purchase Order (PO)</b> untuk material <b>' . esc($namaBarang) . '</b> 
                        agar stok kembali ke level aman sebelum produksi tas terganggu.
                    </p>
                </div>

                <p style="font-size: 13px; color: #888; margin-top: 20px;">
                    Email ini dikirim secara otomatis oleh sistem pada <b>' . $tanggal . ' WIB</b>.<br>
                    Jika ada pertanyaan, hubungi Admin Gudang.
                </p>
            </div>

            <!-- Footer -->
            <div style="background: #343a40; padding: 15px 30px; text-align: center;">
                <p style="color: #adb5bd; font-size: 12px; margin: 0;">' . esc($senderName) . ' | Jl. Raya Pandeglang, Banten</p>
                <p style="color: #6c757d; font-size: 11px; margin: 5px 0 0;">Powered by ROP Notification Engine v1.0</p>
            </div>
        </div>';

        $email->setMessage($message);

        // CI4 email->send() returns bool, does NOT throw exception on SMTP failure
        $sent = $email->send(false);

        if ($sent) {
            log_message('info', "[StockNotifier] ✅ Email ROP berhasil dikirim ke: {$targetEmail} untuk '{$item->nama_barang}'");
        } else {
            $debugLog = $email->printDebugger(['headers']);
            log_message('error', "[StockNotifier] ❌ GAGAL kirim email ke: {$targetEmail}");
            log_message('error', "[StockNotifier] SMTP Debug:\n" . $debugLog);
        }
    }

    private function sendWhatsAppAlert($item, $rop)
    {
        $targetWA   = SettingModel::getValue('target_whatsapp', '');
        $senderName = SettingModel::getValue('sender_name', 'Sistem Inventori PT Vika Putri');

        log_message('info', "[StockNotifier] target_whatsapp dari settings: '{$targetWA}'");

        if (empty($targetWA)) {
            log_message('error', '[StockNotifier] GAGAL: target_whatsapp kosong di tabel settings! WA tidak dikirim.');
            return;
        }

        $stok = (float) $item->stok_tersedia;
        $satuan = $item->satuan;
        $namaBarang = $item->nama_barang;

        $message  = "⚠️ *PERINGATAN STOK KEKURANGAN STOK* ⚠️\n\n";
        $message .= "Sistem Inventori PT Vika Putri mendeteksi stok material KEKURANGAN STOK:\n\n";
        $message .= "📦 *Bahan Baku:* {$namaBarang}\n";
        $message .= "📉 *Sisa Stok:* {$stok} {$satuan}\n";
        $message .= "🔴 *Batas ROP:* {$rop} {$satuan}\n";
        $message .= "📊 *Rumus:* (d×L)+SS = (" . (float)$item->rata_rata_pemakaian . "×" . (int)$item->lead_time . ")+" . (float)$item->safety_stock . "\n\n";
        $message .= "🛒 *Segera lakukan pemesanan ke supplier!*\n";
        $message .= "Hindari terhentinya produksi tas.\n\n";
        $message .= "— _{$senderName}_\n";
        $message .= "_" . date('d F Y, H:i') . " WIB_";

        // Kirim via Fonnte API
        $wa = new \App\Libraries\WhatsAppService();
        $result = $wa->sendMessage($targetWA, $message);

        if ($result['success']) {
            log_message('info', "[StockNotifier] ✅ WhatsApp ROP berhasil dikirim ke: {$targetWA} untuk '{$namaBarang}'");
        } else {
            log_message('error', "[StockNotifier] ❌ GAGAL kirim WhatsApp ke {$targetWA}: " . $result['response']);
        }
    }
}

