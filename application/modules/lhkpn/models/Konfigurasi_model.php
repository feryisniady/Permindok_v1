<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Konfigurasi_model extends CI_Model {

    protected $db_lhkpn;

    public function set_db($db_conn)
    {
        $this->db_lhkpn = $db_conn;
    }

    
    public function get_batas_waktu()
    {
        $query = $this->db_lhkpn->select('batas_waktu')->from('tbl_konfigurasi_lhkpn')->order_by('id', 'DESC')->limit(1)->get();
        return $query->row();
    }

    public function update_batas_waktu($waktu)
    {
        $data = ['batas_waktu' => $waktu];
        return $this->db_lhkpn->update('tbl_konfigurasi_lhkpn', $data);
    }
}
