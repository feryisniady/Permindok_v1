<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


function generate_qr_code($text, $id_spm = null) {
    $CI =& get_instance();
    $CI->load->library('ciqrcode');

    // Gunakan ID SPM atau hash isi QR agar filename unik
    $filename = $id_spm 
    ? 'qr_spm_' . $id_spm . '.png' 
    : 'qr_' . time() . '_' . rand(1000,9999) . '.png';

    $qr_dir = FCPATH . 'assets/qr/';
    $qr_path = $qr_dir . $filename;

    if (!file_exists($qr_path)) {
        if (!is_dir($qr_dir)) {
            mkdir($qr_dir, 0777, true);
        }

        $params['data']     = $text;
        $params['level']    = 'H';
        $params['size']     = 10;
        $params['savename'] = $qr_path;

        $CI->ciqrcode->generate($params);
    }

    return $qr_path;
}



function generate_qr_code_with_logo($text, $id_spm = null)
{
    $CI =& get_instance();
    $CI->load->library('ciqrcode');

    // Path direktori dan nama file QR
    $qr_dir = FCPATH . 'assets/qr/';
    if (!is_dir($qr_dir)) mkdir($qr_dir, 0777, true);

    $filename = $id_spm 
    ? 'qr_spm_' . $id_spm . '.png' 
    : 'qr_' . time() . '_' . rand(1000, 9999) . '.png';

    $qr_path = $qr_dir . $filename;

    // QR config
    $params['data']     = $text;
    $params['level']    = 'H';
    $params['size']     = 10;
    $params['savename'] = $qr_path;

    // Generate QR
    $CI->ciqrcode->generate($params);

    // Tambahkan logo di tengah
    $logo_path = FCPATH . 'dist/assets/img/logo/trunojoyo_transparant.png'; // ganti path sesuai logo kamu
    if (file_exists($logo_path)) {
        $QR = imagecreatefrompng($qr_path);
        $logo = imagecreatefrompng($logo_path);

        $QR_width = imagesx($QR);
        $QR_height = imagesy($QR);

        $logo_width = imagesx($logo);
        $logo_height = imagesy($logo);

        // Resize logo max 20% dari lebar QR
        $logo_qr_width  = $QR_width * 0.2;
        $scale          = $logo_width / $logo_qr_width;
        $logo_qr_height = $logo_height / $scale;

        $logo_resized = imagecreatetruecolor($logo_qr_width, $logo_qr_height);
        imagealphablending($logo_resized, false);
        imagesavealpha($logo_resized, true);

        imagecopyresampled(
            $logo_resized,
            $logo,
            0, 0, 0, 0,
            $logo_qr_width, $logo_qr_height,
            $logo_width, $logo_height
        );

        // Tempel logo ke tengah QR
        $x = ($QR_width - $logo_qr_width) / 2;
        $y = ($QR_height - $logo_qr_height) / 2;

        imagecopy(
            $QR,
            $logo_resized,
            $x, $y,
            0, 0,
            $logo_qr_width, $logo_qr_height
        );

        // Simpan ulang
        imagepng($QR, $qr_path);

        imagedestroy($QR);
        imagedestroy($logo);
        imagedestroy($logo_resized);
    }

    return $qr_path;
}

