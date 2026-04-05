<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Master_dokumen_model extends CI_Model
{
    /** @var CI_DB_query_builder */
    protected $db_ep;

    public function set_db($db_conn)
    {
        $this->db_ep = $db_conn;
    }

    public function get_by_id($id)
    {
        return $this->db_ep->get_where('md_dokumen', ['id_dokumen' => (int)$id])->row_array();
    }

    public function insert($data)
    {
        $this->db_ep->insert('md_dokumen', $data);
        return (int)$this->db_ep->insert_id();
    }

    public function update($id, $data)
    {
        $this->db_ep->where('id_dokumen', (int)$id);
        return $this->db_ep->update('md_dokumen', $data);
    }
}
