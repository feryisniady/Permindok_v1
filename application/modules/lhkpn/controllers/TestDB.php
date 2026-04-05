<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TestDB extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load database secara manual dalam controller
        $this->load->database();
    }

    public function index() {
        // Cek koneksi
        if ($this->db->conn_id) {
            echo "<h3 style='color: green;'>Koneksi ke SQL Server berhasil!</h3>";
        } else {
            echo "<h3 style='color: red;'>Gagal terhubung ke SQL Server.</h3>";
            echo "<pre>";
            print_r($this->db->error()); // Menampilkan error jika ada
            echo "</pre>";
        }
    }

    public function testQuery() {
        // Konfigurasi database manual dalam controller
        $db['hostname'] = '103.146.132.135,500'; // Ganti dengan IP VM SQL Server
        $db['username'] = 'sa'; // Ganti dengan username SQL Server
        $db['password'] = 'SISKEUDES_SPG2023!'; // Ganti dengan password SQL Server
        $db['database'] = 'siskeudes25'; // Ganti dengan nama database
        $db['dbdriver'] = 'sqlsrv';
        $db['dbprefix'] = '';
        $db['pconnect'] = FALSE;
        $db['db_debug'] = TRUE;
        $db['cache_on'] = FALSE;
        $db['cachedir'] = '';
        $db['char_set'] = 'utf8';
        $db['dbcollat'] = 'utf8_general_ci';
        
        $this->load->database($db, TRUE);
        
        // Coba jalankan query
        $query = $this->db->query("SELECT TOP 5 * FROM your_table"); // Ganti your_table dengan tabel di SQL Server

        if ($query->num_rows() > 0) {
            echo "<h3 style='color: green;'>Query berhasil! Data:</h3>";
            echo "<pre>";
            print_r($query->result());
            echo "</pre>";
        } else {
            echo "<h3 style='color: red;'>Query gagal atau tidak ada data.</h3>";
            echo "<pre>";
            print_r($this->db->error()); // Menampilkan error jika ada
            echo "</pre>";
        }
    }
}
