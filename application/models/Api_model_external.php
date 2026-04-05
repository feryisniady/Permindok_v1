<?php
// File: application/models/Api_model_external.php

defined('BASEPATH') OR exit('No direct script access allowed');

class Api_model_external extends CI_Model {

    public function get_all_endpoints()
    {
        return $this->db->get('api_endpoints_external')->result();
    }

    public function get_endpoint_by_id($id)
    {
        return $this->db->get_where('api_endpoints_external', ['id' => $id])->row();
    }

    public function get_endpoint_by_token($token)
    {
        return $this->db->get_where('api_endpoints_external', [
            'token' => $token,
            'is_active' => 1
        ])->row();
    }

    public function insert_endpoint($data)
    {
        $this->db->insert('api_endpoints_external', $data);
        return $this->db->insert_id();
    }

    public function update_endpoint($id, $data)
    {
        return $this->db->update('api_endpoints_external', $data, ['id' => $id]);
    }

    public function delete_endpoint($id)
    {
        $this->db->delete('api_endpoints_external', ['id' => $id]);
        $this->db->delete('api_external_fields', ['id_external_endpoint' => $id]);
    }

    public function get_fields_by_endpoint($id)
    {
        return $this->db->get_where('api_external_fields', ['id_external_endpoint' => $id])->result_array();
    }

    public function save_field_publish($id, $fields)
    {
        $this->db->where('id_external_endpoint', $id)->delete('api_external_fields');
        foreach ($fields as $f) {
            $this->db->insert('api_external_fields', [
                'id_external_endpoint' => $id,
                'field_name' => $f,
                'is_public' => 1
            ]);
        }
    }

    public function get_published_fields($id)
    {
        $this->db->select('field_name');
        $this->db->where(['id_external_endpoint' => $id, 'is_public' => 1]);
        $query = $this->db->get('api_external_fields');
        return $query->result_array();
    }


    public function log_request($id_endpoint, $ip_address) {
        return $this->db->insert('api_external_logs', [
            'id_external_endpoint' => $id_endpoint,
            'requested_at' => date('Y-m-d H:i:s'),
            'ip_address' => $ip_address
        ]);
    }

}
