<?php

namespace App\Libraries;

/**
 * WhatsApp Notification Service via Fonnte API
 * 
 * Mengirim pesan WhatsApp menggunakan Fonnte Gateway API.
 * Dokumentasi: https://fonnte.com/api
 */
class WhatsAppService
{
    /**
     * Fonnte API Token — ganti dengan token akun Fonnte Anda
     */
    private string $apiToken = 'DwZ1yduVDTQmUdKgwViq';

    /**
     * Fonnte API Endpoint
     */
    private string $apiUrl = 'https://api.fonnte.com/send';

    /**
     * Kirim pesan WhatsApp ke nomor tujuan
     *
     * @param string $targetNumber Nomor WA tujuan (format: 08xx atau 628xx)
     * @param string $message      Isi pesan (mendukung format WhatsApp: *bold*, _italic_)
     * @return array ['success' => bool, 'response' => string, 'http_code' => int]
     */
    public function sendMessage(string $targetNumber, string $message): array
    {
        log_message('info', "[WhatsAppService] Mengirim pesan ke: {$targetNumber}");

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => $this->apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'POST',
            CURLOPT_POSTFIELDS     => [
                'target'  => $targetNumber,
                'message' => $message,
            ],
            CURLOPT_HTTPHEADER     => [
                'Authorization: ' . $this->apiToken,
            ],
        ]);

        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error    = curl_error($curl);

        curl_close($curl);

        if ($error) {
            log_message('error', "[WhatsAppService] cURL error: {$error}");
            return [
                'success'   => false,
                'response'  => $error,
                'http_code' => 0,
            ];
        }

        log_message('info', "[WhatsAppService] Response (HTTP {$httpCode}): {$response}");

        $decoded = json_decode($response, true);
        $isSuccess = ($httpCode === 200) && isset($decoded['status']) && $decoded['status'] === true;

        if ($isSuccess) {
            log_message('info', "[WhatsAppService] ✅ Pesan berhasil dikirim ke {$targetNumber}");
        } else {
            log_message('error', "[WhatsAppService] ❌ Gagal kirim ke {$targetNumber}: {$response}");
        }

        return [
            'success'   => $isSuccess,
            'response'  => $response,
            'http_code' => $httpCode,
        ];
    }
}
