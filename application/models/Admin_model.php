<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model
{

    protected $db_starter;

    public function set_db($db_conn)
    {
        $this->db_starter = $db_conn;
    }


    public function get($table, $data = null, $where = null)
    {
        if ($data != null) {
            return $this->db->get_where($table, $data)->row_array();
        } else {
            return $this->db->get_where($table, $where)->result_array();
        }
    }

    public function update($table, $pk, $id, $data)
    {
        $this->db->where($pk, $id);
        return $this->db->update($table, $data);
    }

    public function insert($table, $data, $batch = false)
    {
        return $batch ? $this->db->insert_batch($table, $data) : $this->db->insert($table, $data);
    }

    public function delete($table, $pk, $id)
    {
        return $this->db->delete($table, [$pk => $id]);
    }

    public function getUsers($id)
    {
        /**
         * ID disini adalah untuk data yang tidak ingin ditampilkan. 
         * Maksud saya disini adalah 
         * tidak ingin menampilkan data user yang digunakan, 
         * pada managemen data user
         */
        $this->db->join('tbl_role r', 'u.id_role = r.id_role', 'LEFT');
        $this->db->where('u.id_user !=', $id);
        return $this->db->get('user u')->result_array();
    }


    public function getRole()
    {
        /**
         * Role disini adalah Menampilkan Jenis Role Sesuai Session id_user. 
         */
        $this->db->join('tbl_role r', 'u.id_role = r.id_role', 'LEFT');
        $this->db->where('u.id_user', $this->session->userdata('login_session')['user']);
        return $this->db->get('user u')->row_array();
    }

    
    public function getMax($table, $field, $kode = null)
    {
        $this->db->select_max($field);
        if ($kode != null) {
            $this->db->like($field, $kode, 'after');
        }
        return $this->db->get($table)->row_array()[$field];
    }

    public function count($table)
    {
        return $this->db->count_all($table);
    }

    public function sum($table, $field)
    {
        $this->db->select_sum($field);
        return $this->db->get($table)->row_array()[$field];
    }

    public function min($table, $field, $min)
    {
        $field = $field . ' <=';
        $this->db->where($field, $min);
        return $this->db->get($table)->result_array();
    }

    public function chartSPM($bulan)
    {

        $like = date('Y') . "-". $bulan;
        $this->db->like('created_at', $like, 'both');
        return count($this->db->get('spm')->result_array());
    }


    public function pie(){
        return count($this->db->get('spm')->result_array());

    }


}