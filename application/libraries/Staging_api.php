<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staging_api {

    private $url;
    private $token;

    public function __construct() {
        $CI =& get_instance();
        $CI->config->load('staging_api', TRUE);
        $this->url   = $CI->config->item('staging_api_url', 'staging_api');
        $this->token = $CI->config->item('staging_api_token', 'staging_api');
    }

    // Kirim invoice. $type: 'income' atau 'expense'
    public function kirim_invoice($invoice_number, $amount, $date, $type = 'income') {

        $payload = json_encode([
            'invoice_number' => $invoice_number,
            'type'           => $type,
            'amount'         => (int) $amount,
            'date'           => $date,
        ]);

        $ch = curl_init($this->url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->token,
            ],
        ]);

        $respon = curl_exec($ch);
        $kode   = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error  = curl_error($ch);
        curl_close($ch);

        if ($respon === false) {
            return ['ok' => false, 'pesan' => 'Koneksi gagal: ' . $error];
        }

        $json = json_decode($respon, true);

        if (($kode == 200 || $kode == 201) && !empty($json['status'])) {
            return ['ok' => true, 'pesan' => $json['message'] ?? 'berhasil'];
        }

        return ['ok' => false, 'pesan' => 'HTTP ' . $kode . ': ' . ($json['message'] ?? $respon)];
    }
}