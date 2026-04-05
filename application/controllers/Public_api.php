<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Public_api extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Api_model', 'api');
        $this->load->model('Api_model_external', 'api_ext');
        $this->load->helper(['form', 'url', 'string']);
        $this->load->database();
    }

    public function index($table)
    {
        $token = $this->input->get('token');
        $endpoint = $this->api->get_endpoint($token);

        if (!$endpoint || $endpoint->source_table !== $table) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => false,
                'message' => 'Token atau tabel tidak valid.',
                'data' => []
            ]));
        }

        // Ambil field yang diizinkan
        $allowedFields = $this->api->get_fields_by_endpoint($endpoint->id);
        $fields = array_column($allowedFields, 'field_name');

        if (empty($fields)) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => false,
                'message' => 'Tidak ada field yang dipublish.',
                'data' => []
            ]));
        }

        // Query data
        $this->db->select(implode(',', $fields));
        $data = $this->db->get($endpoint->source_table)->result();

        // Logging
        $this->api->log_request($endpoint->id, $this->input->ip_address());

        // Output
        return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'message' => 'Sukses',
            'data' => $data
        ]));
    }


    /*Copy URL API Publik*/
    public function external()
    {
        $token = $this->input->get('token');
        $endpoint = $this->db->get_where('api_endpoints_external', ['token' => $token, 'is_active' => 1])->row();

        if (!$endpoint) {
            echo json_encode(['status' => false, 'message' => 'Token tidak valid']);
            return;
        }

        $json = @file_get_contents($endpoint->source_url);

        $decoded = json_decode($json, true);
        if (!$decoded || !isset($decoded['data'])) {
            echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan']);
            return;
        }

        $fields = $this->db->get_where('api_external_fields', ['id_external_endpoint' => $endpoint->id])->result_array();
        $allowed = array_column($fields, 'field_name');

        $filtered = array_map(function ($row) use ($allowed) {
            return array_intersect_key($row, array_flip($allowed));
        }, $decoded['data']);


        // Logging
        $this->api_ext->log_request($endpoint->id, $this->input->ip_address());

        return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'message' => 'Sukses',
            'data' => $filtered
        ]));

    }


    
}
