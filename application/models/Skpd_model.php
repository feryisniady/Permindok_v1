<?php
class Skpd_model extends CI_Model {

    private $table = 'skpd';

    public function get_all() {
        return $this->db->get($this->table)->result_array();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, ['id_skpd' => $id])->row_array();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id_skpd' => $id]);
    }

    public function delete($id) {
        return $this->db->delete($this->table, ['id_skpd' => $id]);
    }

    public function map_skpd_by_ids($ids = [])
    {
        if (empty($ids)) return [];

        $clean = [];
        foreach ($ids as $id) {
            $id = (int)$id;
            if ($id > 0) $clean[$id] = $id;
        }
        if (empty($clean)) return [];

        $rows = $this->db->select('id_skpd, nm_skpd')
        ->from('skpd')
        ->where_in('id_skpd', array_values($clean))
        ->get()->result_array();

        $map = [];
        foreach ($rows as $r) {
            $map[(int)$r['id_skpd']] = (string)$r['nm_skpd'];
        }
        return $map;
    }

}
