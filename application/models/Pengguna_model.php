<?php
class Pengguna_model extends CI_Model {

    private $table = 'users';

    public function get_all() {
        return $this->db->get($this->table)->result_array();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }

    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    public function get_roles() {
        return $this->db->get('roles')->result_array();
    }

    public function get_skpd() {
        return $this->db->get('skpd')->result_array();
    }
}
