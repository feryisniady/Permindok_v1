<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Db_config_model extends CI_Model {
    public function __construct() {
        parent::__construct();
        $this->load->database(); // Koneksi ke database utama
    }

    // Fungsi untuk mengambil konfigurasi database berdasarkan nama module
    public function get_db_config($module_name) {
        return $this->db->get_where('tbl_konfigurasi_db', ['nama_module' => $module_name])->row();
    }

    public function test_koneksi($nama_module) {
        $config = $this->get_db_config($nama_module);

        if (!$config) {
            return ['status' => false, 'message' => 'Konfigurasi tidak ditemukan'];
        }

        $mysqli = @new mysqli(
            $config->hostname,
            $config->username,
            $config->password,
            $config->database
        );

        if ($mysqli->connect_error) {
            return ['status' => false, 'message' => 'Koneksi gagal: ' . $mysqli->connect_error];
        }

        return ['status' => true, 'message' => 'Koneksi berhasil!'];
    }

    public function get_all() {
        return $this->db->get('tbl_konfigurasi_db')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('tbl_konfigurasi_db', ['id_konfigurasi' => $id])->row();
    }

}
