<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Qrcode_test extends CI_Controller {

    public function index()
    {
        $this->load->helper('qrcode_helper'); // Pastikan helper dimuat

        $text = "Contoh QR Code dengan Logo\nNo SPM: 12345\nTanggal: " . date('d-m-Y');
        $qr_path = generate_qr_code_with_logo($text);

        echo "<h3>QR Code Berhasil Dibuat</h3>";
        echo "<img src='" . base_url(str_replace(FCPATH, '', $qr_path)) . "' style='max-width: 300px;'><br>";
        echo "<code>" . $qr_path . "</code>";
    }
}
