<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Area extends MY_Controller {

    public function __construct() 
    {
        parent::__construct();

        cek_login();
        // Load konfigurasi koneksi DB dinamis untuk modul MCSP
        $this->load->model('Db_config_model');
        $this->load->model('M_Mcsp', 'mcsp');

        // ambil konfigurasi DB modul MCSP
        $db_config = $this->Db_config_model->get_db_config('mcsp');
        if (!$db_config) {
            show_error('Konfigurasi database MCSP tidak ditemukan.');
        }

        
        $db_conn = [
            'dsn'      => '',
            'hostname' => $db_config->hostname,
            'username' => $db_config->username,
            'password' => $db_config->password,
            'database' => $db_config->database,
            'dbdriver' => 'mysqli',
            'dbprefix' => '',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production'),
            'cache_on' => FALSE,
            'cachedir' => '',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'swap_pre' => '',
            'encrypt' => FALSE,
            'compress' => FALSE,
            'stricton' => FALSE,
            'failover' => array(),
            'save_queries' => TRUE
        ];

        $this->db_mcsp = $this->load->database($db_conn, TRUE);
        $this->mcsp->set_db($this->db_mcsp);
        

        $this->load->library('Datatables_custom');
    }

    public function index() {
        $data = [
            'title' => "Data Area MCSP",
            'area'  =>  $this->mcsp->get_all('mcsp_area'),
            'skpd'  => $this->mcsp->get_all('skpd')
        ];

        $this->template->load('mcsp/tmpl/layout', 'area/data', $data);
    }


    public function ajax_list() {
        // konfigurasi untuk DataTables_custom library
        $config = [
            'table' => 'mcsp_area a',
            'select' => 'a.id_area, a.kode_area, a.nama_area, a.tahun, a.status, s.nm_skpd',
            'join' => [
                ['table' => 'skpd s', 'on' => 'a.id_skpd = s.id_skpd'],
            ],
            'column_order' => ['a.id_area', 'a.tahun', 'a.kode_area', 'a.nama_area', 'a.status'],
            'column_search' => ['a.kode_area', 'a.nama_area', 'a.tahun'],
            'order' => ['a.id_area' => 'DESC'],
            'database' => $this->db_mcsp // penting! pakai koneksi dinamis
        ];

        $this->datatables_custom->initialize($config);
        $list = $this->datatables_custom->get_data();
        $data = [];
        $no = $_POST['start'];

        foreach ($list as $row) {
            $no++;

            // jika SKPD kosong
            $nm_skpd = !empty($row->nm_skpd) ? $row->nm_skpd : '<span class="badge badge-info"><i>Multi SKPD</i></span>';

            // (Opsional) Jika area-nya multi-SKPD (contoh YANBLIK)
            // bisa cek manual: if (in_array($row->kode_area, ['4', 'YANBLIK'])) $nm_skpd = '<span class="text-muted">Multi SKPD</span>';

            $aksi = '
            <button class="btn btn-sm btn-info edit" data-id="'.$row->id_area.'"><i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger hapus" data-id="'.$row->id_area.'"><i class="fa fa-trash"></i></button>
            ';

            $data[] = [
                'no'         => $no,
                'tahun'      => $row->tahun,
                'kode_area'  => $row->kode_area,
                'nama_area'  => $row->nama_area,
                'nm_skpd'    => $nm_skpd, // Sudah diformat aman
                'status'     => $row->status == 'Aktif'
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-danger">Nonaktif</span>',
                'aksi'       => $aksi
            ];
        }

        echo json_encode([
            "draw" => intval($this->input->post('draw')),
            "recordsTotal" => $this->datatables_custom->count_all(),
            "recordsFiltered" => $this->datatables_custom->count_filtered(),
            "data" => $data,
        ]);
    } 

    public function get($id)
    {
        echo json_encode($this->mcsp->get_by_id('mcsp_area', ['id_area' => $id]));
    }

    public function simpan()
    {
        $input = $this->input->post(null, true);
        $data = [
            'kode_area' => $input['kode_area'],
            'nama_area' => $input['nama_area'],
            'id_skpd'   => $input['nm_skpd'],
            'tahun'     => $input['tahun'],
            'status'    => 'Aktif',
            'created_at'=> date('Y-m-d H:i:s')
        ];

        if (!empty($input['id_area'])) {
            $this->mcsp->update('mcsp_area', $data, ['id_area' => $input['id_area']]);
        } else {
            $this->mcsp->insert('mcsp_area', $data);
        }

        echo json_encode(['status' => true]);
    }

    public function hapus($id)
    {
        $this->mcsp->delete('mcsp_area', ['id_area' => $id]);
        echo json_encode(['status' => true]);
    }
}
