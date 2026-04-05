<?php
// File: application/models/Api_model.php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api_model extends CI_Model {

    public function get_all_endpoints()
    {
        return $this->db->get('api_endpoints')->result();
    }

    public function get_endpoint_by_id($id)
    {
        return $this->db->get_where('api_endpoints', ['id' => $id])->row();
    }

    public function get_endpoint($token) {
        return $this->db
        ->where('token', $token)
        ->where('is_active', 1)
        ->get('api_endpoints')
        ->row();
    }

    public function log_request($id_endpoint, $ip_address) {
        return $this->db->insert('api_logs', [
            'id_endpoint' => $id_endpoint,
            'requested_at' => date('Y-m-d H:i:s'),
            'ip_address' => $ip_address
        ]);
    }


    public function get_published_fields($id_endpoint)
    {
        $this->db->select('field_name');
        $this->db->where('id_endpoint', $id_endpoint);
        $this->db->where('is_public', 1);
        $result = $this->db->get('api_fields')->result_array();

        return array_column($result, 'field_name');
    }


    public function get_table_fields_with_status($id_endpoint)
    {
        $endpoint = $this->db->get_where('api_endpoints', ['id' => $id_endpoint])->row();
        if (!$endpoint) return [];

        $table = $endpoint->source_table;
        $query = $this->db->query("DESCRIBE `$table`")->result();

        $this->db->where('id_endpoint', $id_endpoint);
        $published = $this->db->get('api_fields')->result_array();
        $pub_map = array_column($published, 'field_name');

        $result = [];
        foreach ($query as $q) {
            $result[] = [
                'field_name' => $q->Field,
                'is_public' => in_array($q->Field, $pub_map)
            ];
        }
        return $result;
    }

    public function save_field_publish($id_endpoint, $fields)
    {
        $this->db->delete('api_fields', ['id_endpoint' => $id_endpoint]);
        foreach ($fields as $f) {
            $this->db->insert('api_fields', [
                'id_endpoint' => $id_endpoint,
                'field_name' => $f
            ]);
        }
    }


    public function get_fields_by_endpoint($id_endpoint) {
        return $this->db
        ->where('id_endpoint', $id_endpoint)
        ->get('api_fields')
        ->result();
    }

    
}
