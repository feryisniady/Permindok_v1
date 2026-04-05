<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Indikator_sasaran extends MY_Controller {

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
            'title'     => "Data Indikator Sasaran MCSP",
            'sasaran'   =>  $this->mcsp->get_all('mcsp_sasaran'),
            'skpd'      => $this->mcsp->get_all('skpd')
        ];

        $this->template->load('mcsp/tmpl/layout', 'indikator_sasaran/data', $data);
    }


    public function ajax_list()
    {
        $config = [
            'table' => 'mcsp_indikator i',
            'select' => '
            i.id_indikator, 
            i.kode_indikator, 
            i.nama_indikator, 
            i.tahun, 
            i.status, 
            s.nama_sasaran, 
            asp.nama_aspek, 
            sk.nm_skpd
            ',
            'join' => [
                ['table' => 'mcsp_sasaran s', 'on' => 's.id_sasaran = i.id_sasaran'],
                ['table' => 'mcsp_aspek asp', 'on' => 'asp.id_aspek = s.id_aspek'],
                ['table' => 'skpd sk', 'on' => 'sk.id_skpd = s.id_skpd']
            ],
            'column_order' => [
                'i.tahun', 'asp.nama_aspek', 's.nama_sasaran',
                'i.kode_indikator', 'i.nama_indikator', 'sk.nm_skpd'
            ],
            'column_search' => [
                's.id_sasaran','i.kode_indikator', 'i.nama_indikator',
                's.nama_sasaran', 'asp.nama_aspek', 'sk.nm_skpd'
            ],
            'order' => ['i.tahun' => 'DESC'],
            'database' => $this->db_mcsp
        ];

        $this->datatables_custom->initialize($config);
        $list = $this->datatables_custom->get_data();
        $data = [];
        $no = $_POST['start'];

        foreach ($list as $row) {
            $no++;
            $aksi = '
            <button class="btn btn-sm btn-info edit" data-id="'.$row->id_indikator.'">
            <i class="fa fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-danger hapus" data-id="'.$row->id_indikator.'">
            <i class="fa fa-trash"></i>
            </button>
            ';

            $data[] = [
                'no'            => $no,
                'tahun'         => $row->tahun,
                'nama_aspek'    => $row->nama_aspek,
                'nama_sasaran'  => $row->nama_sasaran,
                'kode_indikator' => $row->kode_indikator,
                'nama_indikator' => $row->nama_indikator,
                'status' => $row->status == 'Aktif'
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-danger">Nonaktif</span>',
                'aksi' => $aksi
            ];
        }

        echo json_encode([
            'draw'              => intval($this->input->post('draw')),
            'recordsTotal'      => $this->datatables_custom->count_all(),
            'recordsFiltered'   => $this->datatables_custom->count_filtered(),
            'data'              => $data
        ]);
    }



    public function get($id)
    {
        echo json_encode($this->mcsp->get_by_id('mcsp_indikator', ['id_indikator' => $id]));
    }

    public function simpan()
    {
        $input = $this->input->post(null, true);
        $data = [
            'id_sasaran'    => $input['nama_sasaran'],
            'kode_indikator'  => $input['kode_indikator'],
            'nama_indikator'  => $input['nama_indikator'],
            'tahun'         => $input['tahun'],
            'status'        => 'Aktif',
            'created_at'    => date('Y-m-d H:i:s')
        ];

        if (!empty($input['id_indikator'])) {
            $this->mcsp->update('mcsp_indikator', $data, ['id_indikator' => $input['id_indikator']]);
        } else {
            $this->mcsp->insert('mcsp_indikator', $data);
        }

        echo json_encode(['status' => true]);
    }

    public function hapus($id)
    {
        $this->mcsp->delete('mcsp_indikator', ['id_indikator' => $id]);
        echo json_encode(['status' => true]);
    }
}
