<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api_endpoint_external extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        
        // Cek login hanya untuk halaman manajemen
        if (!in_array($this->router->method, ['external'])) {
            cek_login();
        }
        
        $this->load->model('Api_model_external', 'api_ext');
        $this->load->helper(['form', 'url', 'string']);
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Manajemen API Eksternal';
        $this->template->load('tmpl/layout', 'api_external/index', $data);
    }

    public function ajax_list()
    {
        $list = $this->api_ext->get_all_endpoints();
        $no = 1;
        $data = [];

        foreach ($list as $row) {
            $data[] = [
                'no' => $no++,
                'id' => $row->id,
                'nama_endpoint' => $row->nama_endpoint,
                'deskripsi' => $row->deskripsi,
                'source_url' => $row->source_url,
                'token' => $row->token,
                'is_active' => $row->is_active
            ];
        }

        echo json_encode(['data' => $data]);
    }

    public function simpan()
    {
        $this->form_validation->set_rules('nama_endpoint', 'Nama Endpoint', 'required');
        $this->form_validation->set_rules('source_url', 'URL API Eksternal', 'required|valid_url');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi EndPoint', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return;
        }

        $token = random_string('alnum', 32);
        $data = [
            'nama_endpoint' => $this->input->post('nama_endpoint', true),
            'source_url'    => $this->input->post('source_url', true),
            'deskripsi'     => $this->input->post('deskripsi', true),
            'token'         => $token,
            'is_active'     => 1
        ];

        $this->db->insert('api_endpoints_external', $data);
        echo json_encode(['status' => true, 'message' => 'Endpoint eksternal berhasil ditambahkan.']);
    }

    public function get($id)
    {
        $data = $this->db->get_where('api_endpoints_external', ['id' => $id])->row();
        echo json_encode($data);
    }

    public function update()
    {
        $id = $this->input->post('id');
        $this->form_validation->set_rules('nama_endpoint', 'Nama Endpoint', 'required');
        $this->form_validation->set_rules('source_url', 'URL API Eksternal', 'required|valid_url');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi EndPoint', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return;
        }

        $data = [
            'nama_endpoint' => $this->input->post('nama_endpoint', true),
            'source_url'    => $this->input->post('source_url', true),
            'deskripsi'     => $this->input->post('deskripsi', true),
        ];

        $this->db->update('api_endpoints_external', $data, ['id' => $id]);
        echo json_encode(['status' => true, 'message' => 'Endpoint berhasil diupdate.']);
    }

    public function hapus($id)
    {
        $this->db->delete('api_external_fields', ['id_external_endpoint' => $id]);
        $this->db->delete('api_endpoints_external', ['id' => $id]);
        echo json_encode(['status' => true]);
    }

    /*Get Format JSON Sesuai Interoperabilitas*/
    /*public function get_fields_json($id)
    {
        $endpoint = $this->api_ext->get_endpoint_by_id($id);
        if (!$endpoint) {
            echo json_encode(['status' => false, 'msg' => 'Endpoint tidak ditemukan.']);
            return;
        }

        $url = $endpoint->source_url;
        $json = @file_get_contents($url);
        if (!$json) {
            echo json_encode(['status' => false, 'msg' => 'Gagal mengambil data dari URL.']);
            return;
        }

        $data = json_decode($json, true);
        if (!isset($data['data'][0])) {
            echo json_encode(['status' => false, 'msg' => 'Format JSON tidak sesuai.']);
            return;
        }

        $sample = $data['data'][0]; // hanya satu record
        $existing = $this->api_ext->get_fields_by_endpoint($id);
        $published = array_column($existing, 'field_name');

        $fields = [];
        foreach ($sample as $key => $val) {
            $fields[] = [
                'name' => $key,
                'publish' => in_array($key, $published)
            ];
        }

        echo json_encode(['status' => true, 'fields' => $fields]);
    }*/

    /*MFormat dari 2 URL PUBLIC*/
    public function get_fields_json($id)
    {
        $endpoint = $this->api_ext->get_endpoint_by_id($id);
        if (!$endpoint) {
            echo json_encode(['status' => false, 'msg' => 'Endpoint tidak ditemukan.']);
            return;
        }

        $url = $endpoint->source_url;
        $json = @file_get_contents($url);
        if (!$json) {
            echo json_encode(['status' => false, 'msg' => 'Gagal mengambil data dari URL.']);
            return;
        }



        $data = json_decode($json, true);
        if (!$data) {
            echo json_encode(['status' => false, 'msg' => 'Data tidak bisa di-decode sebagai JSON.']);
            return;
        }

        // ✅ Cek apakah JSON array langsung atau punya key "data"
        $sample = [];

        if (isset($data['data']) && is_array($data['data'])) {
            $sample = $data['data'][0];
        } elseif (isset($data[0])) {
            $sample = $data[0];
        }





        if (!$sample) {
            echo json_encode(['status' => false, 'msg' => 'Format JSON tidak sesuai atau kosong.']);
            return;
        }

        $existing = $this->api_ext->get_fields_by_endpoint($id);
        $published = array_column($existing, 'field_name');

        $fields = [];
        foreach ($sample as $key => $val) {
            $fields[] = [
                'name' => $key,
                'publish' => in_array($key, $published)
            ];
        }

        echo json_encode(['status' => true, 'fields' => $fields]);
    }


    /*public function get_fields_json($id)
    {
        $endpoint = $this->api_ext->get_endpoint_by_id($id);
        if (!$endpoint) {
            echo json_encode(['status' => false, 'msg' => 'Endpoint tidak ditemukan.']);
            return;
        }

        $url = $endpoint->source_url;

        // Tambahkan header authorization jika diisi
        $headers = [];
        if (!empty($endpoint->auth_header)) {
            $headers[] = 'Authorization: Bearer ' . $endpoint->auth_header;
        }

        $context = stream_context_create([
            'http' => [
                'header' => implode("\r\n", $headers)
            ]
        ]);

        $json = @file_get_contents($url, false, $context);
        if (!$json) {
            echo json_encode(['status' => false, 'msg' => 'Gagal mengambil data dari URL.']);
            return;
        }

        $decoded = json_decode($json, true);

        // Cari sample data
        $sample = null;
        if (isset($decoded[0]) && is_array($decoded[0])) {
            $sample = $decoded[0];
        } elseif (isset($decoded['data'][0]) && is_array($decoded['data'][0])) {
            $sample = $decoded['data'][0];
        } else {
            foreach ($decoded as $val) {
                if (is_array($val) && isset($val[0]) && is_array($val[0])) {
                    $sample = $val[0];
                    break;
                }
            }
        }

        if (!$sample) {
            echo json_encode(['status' => false, 'msg' => 'Format JSON tidak sesuai.']);
            return;
        }

        $existing = $this->api_ext->get_fields_by_endpoint($id);
        $published = array_column($existing, 'field_name');

        $fields = [];
        foreach ($sample as $key => $val) {
            $fields[] = [
                'name' => $key,
                'publish' => in_array($key, $published)
            ];
        }

        echo json_encode(['status' => true, 'fields' => $fields]);
    }
*/


    public function simpan_fields()
    {
        $id     = $this->input->post('id');
        $fields = $this->input->post('fields');

        $this->api_ext->save_field_publish($id, $fields);

        echo json_encode(['status' => true, 'msg' => 'Field berhasil disimpan.']);
    }


    /*Preview Dua Format JSON*/
    public function preview_json($token = null)
    {
        if (!$token) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'msg' => 'Token tidak ditemukan']));
        }

        $endpoint = $this->api_ext->get_endpoint_by_token($token);
        if (!$endpoint) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'msg' => 'Token tidak valid']));
        }

        $url = $endpoint->source_url;
        $context = stream_context_create([
            'http' => [
                'ignore_errors' => true,
                'timeout' => 5
            ]
        ]);
        $json = @file_get_contents($url, false, $context);

        if (!$json) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'msg' => 'Gagal mengambil data dari API.']));
        }

        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'msg' => 'Format JSON tidak valid.']));
        }

        // ambil field yg sudah publish
        $publishedFields = array_column($this->api_ext->get_published_fields($endpoint->id), 'field_name');

        // ambil array data
        $dataRows = [];
        if (isset($decoded['data']) && is_array($decoded['data'])) {
            $dataRows = $decoded['data'];
        } elseif (isset($decoded[0])) {
            $dataRows = $decoded;
        }

        if (empty($dataRows)) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'msg' => 'Data kosong atau tidak dapat dikenali.']));
        }

        // ambil hanya field yg dipublish
        $filtered = array_map(function ($row) use ($publishedFields) {
            return array_intersect_key($row, array_flip($publishedFields));
        }, array_slice($dataRows, 0, 10)); // max 10 record

        return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'msg' => 'Berhasil mengambil data.',
            'data' => $filtered
        ]));
    }


    /*Copy URL API Publik*/
    public function external()
    {
        $token = $this->input->get('token');
        $endpoint = $this->db->get_where('api_endpoints_external', ['token' => $token, 'is_active' => 1])->row();

        if (!$endpoint) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'message' => 'Token tidak valid']));
        }

        $headers = [];
        if (!empty($endpoint->auth_header)) {
            $headers[] = "Authorization: {$endpoint->auth_header}";
        }

        $context = stream_context_create([
            "http" => [
                "header" => implode("\r\n", $headers)
            ]
        ]);

        $json = @file_get_contents($endpoint->source_url, false, $context);
        if (!$json) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'message' => 'Gagal mengambil data dari API.']));
        }

        $decoded = json_decode($json, true);
        if (!$decoded) {
            return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'message' => 'Format JSON tidak valid']));
        }

        // Ambil data, bisa langsung array atau dari key 'data'
        $data = isset($decoded['data']) && is_array($decoded['data']) ? $decoded['data'] : $decoded;

        // Ambil hanya field yang dipublish
        $fields = $this->db->get_where('api_external_fields', ['id_external_endpoint' => $endpoint->id, 'is_public' => 1])->result_array();
        $allowed = array_column($fields, 'field_name');

        $filtered = array_map(function ($row) use ($allowed) {
            return array_intersect_key($row, array_flip($allowed));
        }, $data);

        return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => true,
            'message' => 'Sukses',
            'data' => $filtered
        ]));
    }



}
