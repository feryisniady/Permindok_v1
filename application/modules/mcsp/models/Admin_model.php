<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model {

    public function get($table, $where = null, $single = false, $db = null)
    {
        $conn   = $db ?: $this->db;
        $query  = $where ? $conn->get_where($table, $where) : $conn->get($table);
        return $single ? $query->row_array() : $query->result_array();
    }

    public function insert($table, $data, $batch = false, $db = null)
    {
        $conn = $db ?: $this->db;
        if (!$batch) {
            $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
            return $conn->insert($table, $data);
        } else {
            return $conn->insert_batch($table, $data);
        }
    }

    public function update($table, $pk, $id, $data, $db = null)
    {
        $conn = $db ?: $this->db;
        $data['updated_at'] = $data['updated_at'] ?? date('Y-m-d H:i:s');
        $conn->where($pk, $id);
        return $conn->update($table, $data);
    }

    public function delete($table, $pk, $id, $db = null)
    {
        $conn = $db ?: $this->db;
        return $conn->delete($table, [$pk => $id]);
    }

    public function getMax($table, $field, $like = null, $db = null)
    {
        $conn = $db ?: $this->db;
        $conn->select_max($field);
        if ($like) $conn->like($field, $like, 'after');
        return $conn->get($table)->row_array()[$field] ?? null;
    }

    public function count($table, $db = null)
    {
        $conn = $db ?: $this->db;
        return $conn->count_all($table);
    }

    public function sum($table, $field, $db = null)
    {
        $conn = $db ?: $this->db;
        $conn->select_sum($field);
        return $conn->get($table)->row_array()[$field] ?? 0;
    }
}
