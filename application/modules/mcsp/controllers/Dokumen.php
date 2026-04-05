<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Dokumen extends MY_Controller
{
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
            'title'     => "Dokumen Pendukung MCSP",
            'penilaian' => $this->mcsp->get_all('mcsp_penilaian'),
            // 'dokumen'   => $this->dokumen->get_dokumen_by_penilaian($id_penilaian, $id_opd),
            'skpd'      => $this->mcsp->get_all('skpd')
        ];

        $this->template->load('mcsp/tmpl/layout', 'dokumen/data', $data);
    }

    public function ajax_list()
    {
        $config = [
            'table' => 'mcsp_dokumen d',
            'select' => '
            d.id_dokumen,
            d.id_penilaian,
            p.kode_penilaian,
            p.nama_penilaian,
            i.kode_indikator,
            i.nama_indikator,
            s.nama_sasaran,
            asp.kode_aspek,
            asp.nama_aspek,
            a.nama_area,
            d.deskripsi,
            d.nama_dokumen,
            d.jenis_file,
            d.urutan,
            d.status
            ',
            'join' => [
                ['table' => 'mcsp_penilaian p', 'on' => 'p.id_penilaian = d.id_penilaian', 'type' => 'left'],
                ['table' => 'mcsp_indikator i', 'on' => 'i.id_indikator = p.id_indikator', 'type' => 'left'],
                ['table' => 'mcsp_sasaran s', 'on' => 's.id_sasaran = i.id_sasaran', 'type' => 'left'],
                ['table' => 'mcsp_aspek asp', 'on' => 's.id_aspek = asp.id_aspek', 'type' => 'left'],
                ['table' => 'mcsp_area a', 'on' => 'asp.id_area = a.id_area', 'type' => 'left']
            ],
            'column_order' => [
                'd.id_penilaian', 'd.id_dokumen', 'a.nama_area', 's.nama_sasaran',
                'i.kode_indikator', 'p.kode_penilaian', 'd.nama_dokumen'
            ],
            'column_search' => [
                'a.nama_area', 's.nama_sasaran', 'i.nama_indikator',
                'p.kode_penilaian', 'p.nama_penilaian', 'd.nama_dokumen'
            ],
            // 'order' => ['d.id_dokumen' => 'DESC'],
            'order' => ['d.id_penilaian' => 'ASC'],
            'database' => $this->db_mcsp
        ];

        $this->datatables_custom->initialize($config);
        $list = $this->datatables_custom->get_data();
        $data = [];
        $no = $_POST['start'];

        foreach ($list as $row) {
            $no++;

            $aksi = '
            <button class="btn btn-sm btn-info edit" data-id="'.$row->id_dokumen.'">
            <i class="fa fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-danger hapus" data-id="'.$row->id_dokumen.'">
            <i class="fa fa-trash"></i>
            </button>
            ';

            $data[] = [
                'no'             => $no,
                /*'area'           => $row->nama_area,
                'aspek'          => $row->nama_aspek,   
                'sasaran'        => $row->nama_sasaran,
                'indikator'      => "<strong>{$row->kode_indikator}</strong> — {$row->nama_indikator}",*/
                'penilaian'      => "<strong>{$row->kode_penilaian}</strong> — {$row->nama_penilaian}",
                'nama_dokumen'   => $row->nama_dokumen,
                'deskripsi'     => $row->deskripsi,
                'jenis_file'     => strtoupper($row->jenis_file),
                'status'         => $row->status == '1'
                ? '<span class="badge badge-success">Aktif</span>'
                : '<span class="badge badge-secondary">Nonaktif</span>',
                'aksi'           => $aksi
            ];
        }

        echo json_encode([
            "draw"              => intval($this->input->post('draw')),
            "recordsTotal"      => $this->datatables_custom->count_all(),
            "recordsFiltered"   => $this->datatables_custom->count_filtered(),
            "data" => $data
        ]);
    }

    public function get($id)
    {
        echo json_encode($this->mcsp->get_by_id('mcsp_dokumen', ['id_dokumen' => $id]));
    }

    public function simpan()
    {
        $input = $this->input->post(null, true);
        $data = [
            'id_penilaian'      => $input['nama_penilaian'],
            'nama_dokumen'      => $input['nama_dokumen'],
            'deskripsi'         => $input['deskripsi'],
            'status'            => $input['status'],
            'created_at'        => date('Y-m-d H:i:s')
        ];

        if (!empty($input['id_dokumen'])) {
            $this->mcsp->update('mcsp_dokumen', $data, ['id_dokumen' => $input['id_dokumen']]);
        } else {
            $this->mcsp->insert('mcsp_dokumen', $data);
        }

        echo json_encode(['status' => true]);
    }

    public function hapus($id)
    {
        $this->mcsp->delete('mcsp_dokumen', ['id_dokumen' => $id]);
        echo json_encode(['status' => true]);
    }

    /** 🔹 AJAX ambil tabel dokumen */
    public function get_dokumen($id_penilaian)
    {
        $id_opd = $this->session->userdata('login_session')['id_opd'];
        $data = [
            'penilaian' => $this->mcsp->get_all('mcsp_penilaian'),
            'dokumen'   => $this->dokumen->get_dokumen_by_penilaian($id_penilaian, $id_opd)
        ];

        $this->template->load('mcsp/tmpl/layout', 'dokumen/data', $data);
    }

    /** 🔹 Proses upload file */
    public function upload_file()
    {
        $id_dokumen = $this->input->post('id_dokumen');
        $id_opd = $this->session->userdata('login_session')['id_opd'];

        $config['upload_path']   = './uploads/mcsp/';
        $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx|jpg|png';
        // $config['max_size']      = 5120; // 5MB

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_dokumen')) {
            $error = ['error' => strip_tags($this->upload->display_errors())];
            return $this->output->set_content_type('application/json')->set_output(json_encode($error));
        }

        $fileData = $this->upload->data();
        $dataFile = [
            'nama_file' => $fileData['file_name'],
            'path_file' => 'uploads/mcsp/' . $fileData['file_name'],
            'status' => 'Draft',
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $this->dokumen->simpan_upload($id_dokumen, $id_opd, $dataFile);

        return $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode(['success' => true, 'file' => $fileData['file_name']]));
    }
}
