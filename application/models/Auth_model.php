<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth_model extends CI_Model 
{

    private $users; // Koneksi database dinamis

    public function cek_username($username) {
        return $this->db->get_where('users', ['username' => $username])->row_array();
    }

    public function get_password($username) {
        $user = $this->db->get_where('users', ['username' => $username])->row_array();
        return $user ? $user['password'] : null;
    }

    public function userdata($username) {
        return $this->db->get_where('users', ['username' => $username])->row_array();
    }

    public function get_roles($id_roles)
    {
        return $this->db->get_where('roles',['id_roles' => $id_roles])->row_array();    
    }

    public function get_skpd($id_skpd)
    {
        return $this->db->get_where('skpd',['id_skpd' => $id_skpd])->row_array();    
    }

    public function get_peserta($id_peserta)
    {
        return $this->db->get_where('peserta',['id_peserta' => $id_peserta])->row_array();    
    }

    
}
