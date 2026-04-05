<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Aspek extends MY_Controller {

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
            'title' => "Data Aspek MCSP",
            'area'  =>  $this->mcsp->get_all('mcsp_area'),
            'skpd'  => $this->mcsp->get_all('skpd')
        ];

        $this->template->load('mcsp/tmpl/layout', 'aspek/data', $data);
    }


    public function ajax_list() {
        // konfigurasi untuk DataTables_custom library
        $config = [
            'table' => 'mcsp_aspek a',
            'select' => 'a.`id_aspek`, b.`kode_area`, b.`nama_area`, a.`tahun`, a.`kode_aspek`, a.`nama_aspek`, a.`status`, s.nm_skpd',
            'join' => [
                ['table' => 'mcsp_area b', 'on' => 'a.id_area = b.id_area'],
                ['table' => 'skpd s', 'on' => 'a.id_skpd = s.id_skpd'],
            ],
            'column_order' => ['a.id_aspek', 'a.tahun', 'b.`nama_area`', 'a.kode_aspek', 'a.nama_aspek', 'a.status'],
            'column_search' => ['b.id_area','b.nama_area','a.kode_aspek', 'a.nama_aspek', 'a.tahun', 's.nm_skpd'],
            'order' => ['a.id_aspek' => 'DESC'],
            'database' => $this->db_mcsp // penting! pakai koneksi dinamis
        ];

        $this->datatables_custom->initialize($config);
        $list = $this->datatables_custom->get_data();
        $data = [];
        $no = $_POST['start'];

        foreach ($list as $row) {
            $no++;

            $aksi = '
            <button class="btn btn-sm btn-info edit" data-id="'.$row->id_aspek.'"><i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger hapus" data-id="'.$row->id_aspek.'"><i class="fa fa-trash"></i></button>
            ';

            $data[] = [
                'no'            => $no,
                'tahun'         => $row->tahun,
                'kode_area'     => $row->kode_area,
                'nama_area'     => $row->nama_area,
                'kode_aspek'    => $row->kode_aspek,
                'nama_aspek'    => $row->nama_aspek,
                'nm_skpd'       => $row->nm_skpd,
                'status'        => $row->status == 'Aktif'
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-danger">Nonaktif</span>',
                'aksi'      => $aksi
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
        echo json_encode($this->mcsp->get_by_id('mcsp_aspek', ['id_aspek' => $id]));
    }

    public function simpan()
    {
        $input = $this->input->post(null, true);
        $data = [
            'id_area'       => $input['nama_area'],
            'kode_aspek'    => $input['kode_aspek'],
            'nama_aspek'    => $input['nama_aspek'],
            'id_skpd'       => $input['nm_skpd'],
            'tahun'         => $input['tahun'],
            'status'        => 'Aktif',
            'created_at'    => date('Y-m-d H:i:s')
        ];

        if (!empty($input['id_aspek'])) {
            $this->mcsp->update('mcsp_aspek', $data, ['id_aspek' => $input['id_aspek']]);
        } else {
            $this->mcsp->insert('mcsp_aspek', $data);
        }

        echo json_encode(['status' => true]);
    }

    public function hapus($id)
    {
        $this->mcsp->delete('mcsp_aspek', ['id_aspek' => $id]);
        echo json_encode(['status' => true]);
    }
}
