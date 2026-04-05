<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('upload_foto_peserta')) {
    function upload_foto_peserta($input_name = 'foto') {
        $CI =& get_instance();
        $CI->load->library('upload');

        $foto = '';
        if (!empty($_FILES[$input_name]['name'])) {

            $config['upload_path']   = './dist/uploads/foto_peserta/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['file_name']     = 'peserta_' . time() . '_' . rand(100,999);
            $config['max_size']      = 2048;

            $tmp_file = $_FILES[$input_name]['tmp_name'];

            // Proteksi MIME type
            $finfo  = finfo_open(FILEINFO_MIME_TYPE);
            $mime   = finfo_file($finfo, $tmp_file);
            finfo_close($finfo);

            $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!in_array($mime, $allowed_mimes) || !getimagesize($tmp_file)) {
                return ['status' => false, 'msg' => 'File tidak valid (bukan gambar asli atau berbahaya).'];
            }

            $CI->upload->initialize($config);

            if (!$CI->upload->do_upload($input_name)) {
                return ['status' => false, 'msg' => $CI->upload->display_errors('', '')];
            }

            $foto = $CI->upload->data('file_name');
        }

        return ['status' => true, 'file_name' => $foto];
    }
}


if (!function_exists('upload_sertifikat')) {
    function upload_sertifikat($input_name = 'sertifikat') {
        $CI =& get_instance();
        $CI->load->library('upload');

        if (!empty($_FILES[$input_name]['name'])) {
            $config['upload_path']   = './dist/uploads/sertifikat/';
            $config['allowed_types'] = 'pdf';
            $config['file_name']     = 'sertifikat_' . time() . '_' . rand(100,999);
            $config['max_size']      = 5120; // Maks 5 MB

            $CI->upload->initialize($config);

            if (!$CI->upload->do_upload($input_name)) {
                return ['status' => false, 'msg' => $CI->upload->display_errors('', '')];
            }

            return ['status' => true, 'file_name' => $CI->upload->data('file_name')];
        }

        return ['status' => false, 'msg' => 'Tidak ada file diupload.'];
    }
}


if (!function_exists('upload_video_materi')) {
    function upload_video_materi($input_name = 'video') {
        $CI =& get_instance();
        $CI->load->library('upload');

        if (!empty($_FILES[$input_name]['name'])) {
            $config['upload_path']   = './dist/uploads/video/';
            $config['allowed_types'] = 'mp4|mkv|webm';
            $config['file_name']     = 'video_' . time() . '_' . rand(100,999);
            $config['max_size']      = 51200; // 50 MB

            $CI->upload->initialize($config);

            if (!$CI->upload->do_upload($input_name)) {
                return ['status' => false, 'msg' => $CI->upload->display_errors('', '')];
            }

            return ['status' => true, 'file_name' => $CI->upload->data('file_name')];
        }

        return ['status' => false, 'msg' => 'Tidak ada file diupload.'];
    }
}


if (!function_exists('upload_gambar_soal')) {
    function upload_gambar_soal($input_name = 'gambar') {
        $CI =& get_instance();
        $CI->load->library('upload');

        if (!empty($_FILES[$input_name]['name'])) {
            $config['upload_path']   = './dist/uploads/gambar_soal/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['file_name']     = 'soal_' . time() . '_' . rand(100,999);
            $config['max_size']      = 2048; // 2 MB

            $tmp_file = $_FILES[$input_name]['tmp_name'];

            // Proteksi: validasi MIME dan keaslian gambar
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime  = finfo_file($finfo, $tmp_file);
            finfo_close($finfo);

            $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($mime, $allowed_mimes) || !getimagesize($tmp_file)) {
                return ['status' => false, 'msg' => 'File bukan gambar asli atau berbahaya.'];
            }

            $CI->upload->initialize($config);
            if (!$CI->upload->do_upload($input_name)) {
                return ['status' => false, 'msg' => $CI->upload->display_errors('', '')];
            }

            return ['status' => true, 'file_name' => $CI->upload->data('file_name')];
        }

        return ['status' => false, 'msg' => 'Tidak ada file gambar yang diupload.'];
    }
}



