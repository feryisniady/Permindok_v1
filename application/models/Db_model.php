<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Db_model extends CI_Model {
    private $db_dynamic; // Koneksi database dinamis

    public function __construct() {
        parent::__construct();
        $this->load->model('Db_config_model');

        // Ambil konfigurasi database untuk modul "lhkpn"
        $db_config = $this->Db_config_model->get_db_config('spm_aklap');

        if ($db_config) {
            // Buat koneksi database dinamis
            $db_conn = [
                'dsn'      => '',
                'hostname' => $db_config->hostname,
                'username' => $db_config->username,
                'password' => $db_config->password,
                'database' => $db_config->database,
                'dbdriver' => 'mysqli',
                'dbprefix' => '',
                'pconnect' => FALSE,
                'db_debug' => (ENVIRONMENT !== 'production'),
                'cache_on' => FALSE,
                'cachedir' => '',
                'char_set' => 'utf8',
                'dbcollat' => 'utf8_general_ci',
                'swap_pre' => '',
                'encrypt' => FALSE,
                'compress' => FALSE,
                'stricton' => FALSE,
                'failover' => array(),
                'save_queries' => TRUE
            ];

            // Load koneksi database dinamis
            $this->db_dynamic = $this->load->database($db_conn, TRUE);
        } else {
            log_message('error', 'Konfigurasi database tidak ditemukan untuk module: SIP');
        }
    }
}
