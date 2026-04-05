<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api_endpoint extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        cek_login(); // pastikan fungsi ini tersedia di helper
        $this->load->model('Api_model', 'api');
        $this->load->helper(['form', 'url', 'string']);
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Manajemen API Endpoint';
        $this->template->load('tmpl/layout', 'api_endpoint/index', $data);
    }

    public function ajax_list()
    {
        $list = $this->api->get_all_endpoints();
        $no = 1;
        $data = [];

        foreach ($list as $row) {
            $data[] = [
                'no' => $no++,
                'id' => $row->id,
                'nama_endpoint' => $row->nama_endpoint,
                'deskripsi' => $row->deskripsi,
                'source_table' => $row->source_table,
                'token' => $row->token,
                'is_active' => $row->is_active
            ];
        }

        echo json_encode(['data' => $data]);
    }

    public function simpan()
    {
        $this->form_validation->set_rules('nama_endpoint', 'Nama Endpoint', 'required');
        $this->form_validation->set_rules('source_table', 'Tabel Database', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi EndPoint', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                'status' => false,
                'message' => validation_errors()
            ]);
            return;
        }

        $token = random_string('alnum', 32);

        $data = [
            'nama_endpoint' => $this->input->post('nama_endpoint', true),
            'source_table'  => $this->input->post('source_table', true),
            'deskripsi'     => $this->input->post('deskripsi', true),
            'token'         => $token,
            'is_active'     => 1
        ];

        $this->db->insert('api_endpoints', $data);

        echo json_encode([
            'status' => true,
            'message' => 'Endpoint berhasil ditambahkan.'
        ]);
    }


    public function get($id)
    {
        $data = $this->db->get_where('api_endpoints', ['id' => $id])->row();
        echo json_encode($data);
    }


    public function update()
    {
        $id = $this->input->post('id');
        $this->form_validation->set_rules('nama_endpoint', 'Nama Endpoint', 'required');
        $this->form_validation->set_rules('source_table', 'Tabel Database', 'required');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi EndPoint', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return;
        }

        $data = [
            'nama_endpoint' => $this->input->post('nama_endpoint', true),
            'source_table'  => $this->input->post('source_table', true),
            'deskripsi'     => $this->input->post('deskripsi', true),
        ];

        $this->db->update('api_endpoints', $data, ['id' => $id]);
        echo json_encode(['status' => true, 'message' => 'Endpoint berhasil diupdate.']);
    }


    public function hapus($id)
    {
        $this->db->delete('api_endpoints', ['id' => $id]);
        $this->db->delete('api_fields', ['id_endpoint' => $id]);

        echo json_encode(['status' => true, 'message' => 'Data berhasil dihapus.']);
    }


    public function json_preview($id = null)
    {
        if (!$id) show_404();

        $endpoint = $this->api->get_endpoint_by_id($id);
        if (!$endpoint) show_404();

        $fields = $this->api->get_published_fields($id);
        if (!$fields) {
            echo json_encode(['status' => false, 'msg' => 'Tidak ada field yang dipublish.']);
            return;
        }

        $this->db->select(implode(',', $fields));
        $data = $this->db->get($endpoint->source_table)->result();

        header('Content-Type: application/json');
        echo json_encode($data, JSON_PRETTY_PRINT);
    }

    public function preview($token)
    {
        $endpoint = $this->db->get_where('api_endpoints', ['token' => $token, 'is_active' => 1])->row();
        if (!$endpoint) {
            show_404();
        }

        // Ambil field yang dipublish
        $fields = $this->db->select('field_name')->get_where('api_fields', [
            'id_endpoint' => $endpoint->id
        ])->result_array();
        $fieldList = array_column($fields, 'field_name');

        // Query data dari tabel
        $this->db->select($fieldList);
        $data = $this->db->get($endpoint->source_table)->result();

        return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'message' => 'Sukses',
            'data' => $data
        ]));

        // echo json_encode($data, JSON_PRETTY_PRINT);
    }


    public function get_publish_fields($id)
    {
        $fields = $this->api->get_table_fields_with_status($id);
        echo json_encode([
            'status' => true,
            'fields' => $fields
        ]);
    }

    public function save_publish_fields()
    {
        $id     = $this->input->post('id_endpoint');
        $fields = $this->input->post('fields'); // array
        $this->api->save_field_publish($id, $fields);
        echo json_encode(['status' => true, 'msg' => 'Field berhasil disimpan']);
    }


    public function get_fields($id_endpoint)
    {
        $fields = $this->api->get_table_fields_with_status($id_endpoint);
        echo json_encode([
            'status' => true,
            'fields' => $fields
        ]);
    }

    public function simpan_fields()
    {
        $id = $this->input->post('id_endpoint');
        $fields = $this->input->post('fields') ?? [];

        $this->api->save_field_publish($id, $fields);

        echo json_encode([
            'status' => true,
            'message' => 'Field berhasil disimpan.'
        ]);
    }

    public function toggle_status($id)
    {
        $endpoint = $this->db->get_where('api_endpoints', ['id' => $id])->row();
        if (!$endpoint) {
            echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan.']);
            return;
        }

        $new_status = $endpoint->is_active ? 0 : 1;

        $this->db->update('api_endpoints', ['is_active' => $new_status], ['id' => $id]);

        echo json_encode(['status' => true, 'message' => 'Status berhasil diubah.']);
    }




}
