<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Penilaian extends MY_Controller {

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
            'title'     => "Data Penilaiaan MCSP",
            'indikator' =>  $this->mcsp->get_all('mcsp_indikator'),
            'skpd'      => $this->mcsp->get_all('skpd')
        ];

        $this->template->load('mcsp/tmpl/layout', 'penilaian/data', $data);
    }


    public function ajax_list()
    {
        // pastikan tidak ada => nyasar di array config ini
        $config = [
            'table'  => 'mcsp_penilaian p',
            'select' => 'p.id_penilaian,p.kode_penilaian,p.nama_penilaian,p.kriteria_penilaian,p.bobot,p.status,p.created_at,i.id_indikator,i.kode_indikator,i.nama_indikator',
            'join'   => [
                // jangan tulis 'left' saja; gunakan key 'type' => 'LEFT'
                ['table' => 'mcsp_indikator i', 'on' => 'i.id_indikator = p.id_indikator', 'type' => 'LEFT'],
            ],
            'column_order'  => ['p.id_penilaian','p.kode_penilaian','p.nama_penilaian','i.nama_indikator','p.bobot','p.status','p.created_at'],
            'column_search' => ['i.id_indikator','p.kode_penilaian', 'p.kode_penilaian','p.nama_penilaian','i.nama_indikator'],
            // bentuknya harus seperti ini (key => value di dalam array)
            'order'         => ['p.id_penilaian' => 'DESC'],
            'database'      => $this->db_mcsp
        ];

        $this->datatables_custom->initialize($config);
        $list = $this->datatables_custom->get_data();

        $data = [];
        $no = intval($this->input->post('start'));

        foreach ($list as $row) {
            $no++;
            $aksi = '
            <button class="btn btn-sm btn-info edit" data-id="'.$row->id_penilaian.'"><i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-danger hapus" data-id="'.$row->id_penilaian.'"><i class="fa fa-trash"></i></button>
            ';

            $data[] = [
                'no'             => $no,
                'kode_penilaian' => $row->kode_penilaian,
                'nama_penilaian' => $row->nama_penilaian,
                'nama_indikator' => $row->nama_indikator,
                'kriteria_penilaian'    => $row->kriteria_penilaian,
                'bobot'          => number_format((float)$row->bobot, 2),
                'status'         => $row->status === 'Terverifikasi'
                ? '<span class="badge badge-success">Terverifikasi</span>'
                : ($row->status === 'Revisi'
                    ? '<span class="badge badge-warning">Revisi</span>'
                    : '<span class="badge badge-secondary">Belum Diverifikasi</span>'),
                'aksi'           => $aksi
            ];
        }

        echo json_encode([
            'draw'            => intval($this->input->post('draw')),
            'recordsTotal'    => $this->datatables_custom->count_all(),
            'recordsFiltered' => $this->datatables_custom->count_filtered(),
            'data'            => $data
        ]);
    }

    public function get($id)
    {
        $id = (int)$id;
        $row = $this->db_mcsp
        ->select('p.*, i.nama_indikator')
        ->from('mcsp_penilaian p')
        ->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'LEFT')
        ->where('p.id_penilaian', $id)
        ->get()->row_array();

        echo json_encode($row);
    }

    public function simpan()
    {
        $id_penilaian       = $this->input->post('id_penilaian');
        $data = [
            'id_indikator'      => $this->input->post('nama_indikator', true),
            'kode_penilaian'    => $this->input->post('kode_penilaian', true),
            'nama_penilaian'    => $this->input->post('nama_penilaian', true),
            'kriteria_penilaian'=> $this->input->post('kriteria_penilaian'), // summernote (HTML)
            'bobot'             => str_replace(',', '.', $this->input->post('bobot', true)),
            'status'            => $this->input->post('status', true), // 'Belum Diverifikasi'|'Terverifikasi'|'Revisi'
            'keterangan'        => $this->input->post('keterangan', true),
            'updated_at'        => date('Y-m-d H:i:s')
        ];

        if ($id_penilaian) {
            $this->db_mcsp->update('mcsp_penilaian', $data, ['id_penilaian' => $id_penilaian]);
            $msg = 'Data berhasil diperbarui';
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->db_mcsp->insert('mcsp_penilaian', $data);
            $msg = 'Data berhasil disimpan';
        }

        echo json_encode(['status' => true, 'msg' => $msg]);
    }

    public function hapus($id)
    {
        $id = (int)$id;
        $this->db_mcsp->delete('mcsp_penilaian', ['id_penilaian' => $id]);
        echo json_encode(['status' => true, 'msg' => 'Data berhasil dihapus']);
    }
}
