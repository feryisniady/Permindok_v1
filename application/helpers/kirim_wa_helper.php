<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * 🔹 Helper untuk kirim WhatsApp menggunakan API Fonnte
 */
function kirim_wa($tujuan, $pesan, $apikunci = null)
{
    $CI =& get_instance();

    // Ambil API key dari config jika tidak diberikan
    if ($apikunci == null) {
        $CI->load->config('wa_config');
        $apikunci = $CI->config->item('fonnte_api_key');
    }

    $data = [
        'target'      => preg_replace('/[^0-9]/', '', $tujuan),
        'message'     => $pesan,
        'countryCode' => '62',
    ];

    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://api.fonnte.com/send",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_HTTPHEADER => ["Authorization: $apikunci"],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        log_message('error', 'WhatsApp Error: ' . $err);
        return ['success' => false, 'error' => $err];
    } else {
        $result = json_decode($response, true);
        // Catat log kirim WA ke file
        $log_line = "[" . date('Y-m-d H:i:s') . "] To: {$tujuan} | " . substr($pesan, 0, 80) . "\n";
        file_put_contents(APPPATH . 'logs/mcsp_wa_log.txt', $log_line, FILE_APPEND);
        return $result;
    }
}
