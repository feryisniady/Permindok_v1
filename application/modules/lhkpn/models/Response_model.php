<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Response_model extends CI_Model {

    protected $db_lhkpn;

    public function set_db($db_conn)
    {
        $this->db_lhkpn = $db_conn;
    }
    
    public function getGrafikBySatker() {
        $this->db_lhkpn->select('b.mst_satker, COUNT(*) AS jumlah');
        $this->db_lhkpn->join('tbl_simpeg b', 'a.id_simpeg = b.id_simpeg', 'LEFT');
        $this->db_lhkpn->from('tbl_response a');
        $this->db_lhkpn->group_by('b.mst_satker');
        $this->db_lhkpn->order_by('jumlah', 'DESC');
        $query = $this->db_lhkpn->get();
        return $query->result();
    }


}
