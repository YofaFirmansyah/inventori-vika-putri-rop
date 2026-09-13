<?php

namespace App\Controllers;

class TestEmail extends BaseController
{
    public function index()
    {
        // Step 1: Diagnostic
        echo '<h3>🔍 SMTP Diagnostic</h3>';
        echo '<p><b>OpenSSL:</b> ' . (extension_loaded('openssl') ? '✅ Yes' : '❌ No') . '</p>';

        // Step 2: Force Gmail config directly — bypass any .env caching
        $email = \Config\Services::email();
        
        $email->initialize([
            'protocol'   => 'smtp',
            'SMTPHost'   => 'smtp.gmail.com',
            'SMTPPort'   => 587,
            'SMTPUser'   => 'apoygans69@gmail.com',
            'SMTPPass'   => 'ymzbrwztkqmtxokn',
            'SMTPCrypto' => 'tls',
            'mailType'   => 'html',
            'SMTPTimeout' => 30,
            'newline'    => "\r\n",
            'CRLF'       => "\r\n",
        ]);

        echo '<p><b>SMTPHost:</b> smtp.gmail.com (forced via initialize)</p>';
        echo '<p><b>SMTPPort:</b> 587</p>';
        echo '<p><b>SMTPCrypto:</b> TLS</p>';
        echo '<p><b>SMTPUser:</b> apoygans69@gmail.com</p>';
        echo '<hr>';

        $email->setFrom('apoygans69@gmail.com', 'Sistem Inventori Vika Putri');
        $email->setTo('apoygans69@gmail.com');
        $email->setSubject('Test Gmail SMTP - Sistem Inventori PT Vika Putri');
        $email->setMessage('
            <h2 style="color:#007bff;">✅ Test Email Berhasil!</h2>
            <p>Ini adalah email uji coba dari <b>Sistem Inventori PT Vika Putri</b>.</p>
            <p>Konfigurasi <b>Gmail SMTP Port 587 / TLS</b> berhasil.</p>
            <hr>
            <small style="color:#888;">Dikirim pada: ' . date('d F Y, H:i:s') . ' WIB</small>
        ');

        if ($email->send()) {
            echo '<h2 style="color:green;">✅ Email berhasil dikirim! Cek inbox Gmail Anda.</h2>';
        } else {
            $debug = $email->printDebugger();
            log_message('error', '[TestEmail] SMTP gagal: ' . $debug);
            echo '<h2 style="color:red;">❌ Gagal mengirim email.</h2>';
            echo '<pre>' . $debug . '</pre>';
        }
    }
}
