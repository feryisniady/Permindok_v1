<?php
defined('BASEPATH') or exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Dokumen_upload extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        cek_login();
        // Load konfigurasi koneksi DB dinamis untuk modul MCSP
        $this->load->model('Db_config_model');
        $this->load->model('M_Dokumen', 'dokumen');

        // 🔹 Buat koneksi dinamis ke dua database (MCSP & DB utama)
        $this->db_mcsp = $this->load_dynamic_db('mcsp');
        $this->db_main = $this->load_dynamic_db('sitemanapip');

        // 🔹 Set koneksi ke model (dua parameter)
        $this->dokumen->set_db($this->db_mcsp, $this->db_main);
        

        $this->load->library('Datatables_custom');
    }

    public function index() {
        $data = [
            'title'     => "Dokumen Upload MCSP"
        ];

        $this->template->load('mcsp/tmpl/layout', 'dokumen/upload', $data);
    }

    public function ajax_list()
    {

    // Ambil nama database utama (untuk join lintas DB)
    $db_main_name = $this->db_main->database;  // misal: 'sitemanapip'

    // Konfigurasi untuk DataTables
    $config = [
        'table' => 'mcsp_upload u',
        'select' => "
        sk.nm_skpd,
        u.*,
        u.status AS status_upload,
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
        ",
        'join' => [
            ['table' => 'mcsp_dokumen d', 'on' => 'u.id_dokumen = d.id_dokumen', 'type' => 'left'],
            ['table' => 'mcsp_penilaian p', 'on' => 'd.id_penilaian = p.id_penilaian', 'type' => 'left'],
            ['table' => 'mcsp_indikator i', 'on' => 'p.id_indikator = i.id_indikator', 'type' => 'left'],
            ['table' => 'mcsp_sasaran s', 'on' => 'i.id_sasaran = s.id_sasaran', 'type' => 'left'],
            ['table' => 'mcsp_aspek asp', 'on' => 's.id_aspek = asp.id_aspek', 'type' => 'left'],
            ['table' => 'mcsp_area a', 'on' => 'asp.id_area = a.id_area', 'type' => 'left'],
            ['table' => 'skpd sk', 'on' => 'u.id_opd = sk.id_skpd', 'type' => 'left'],

            // 🔹 Join lintas database ke tabel users (di DB utama)
            // ['table' => "{$db_main_name}.users us", 'on' => 'u.verified_by = us.id_users', 'type' => 'left'],
        ],
        'column_order' => [
            'u.id_upload','d.id_penilaian', 'd.id_dokumen', 'a.nama_area', 's.nama_sasaran',
            'i.kode_indikator', 'p.kode_penilaian', 'd.nama_dokumen'
        ],
        'column_search' => [
            'a.nama_area', 's.nama_sasaran', 'i.nama_indikator',
            'p.nama_penilaian', 'd.nama_dokumen'
        ],
        'order' => ['u.id_upload' => 'DESC'],
            'database' => $this->db_mcsp // gunakan koneksi MCSP
        ];

        $this->datatables_custom->initialize($config);
        $list = $this->datatables_custom->get_data();
        $data = [];
        $no = intval($this->input->post('start'));

        foreach ($list as $row) {
            $no++;

            $aksi = '
            <button class="btn btn-sm btn-info uploadedit" data-id="'.$row->id_upload.'">
            <i class="fa fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-danger uploadhapus" data-id="'.$row->id_upload.'">
            <i class="fa fa-trash"></i>
            </button>
            ';

            $data[] = [
                'no'                => $no,
                'nm_skpd'           => $row->nm_skpd,
                'nama_indikator'    => "<strong>{$row->kode_indikator}</strong> — {$row->nama_indikator}",
                'nama_penilaian'    => "<strong>{$row->kode_penilaian}</strong> — {$row->nama_penilaian}",
                'nama_dokumen'      => $row->nama_dokumen,
                'file'              => $row->path_file ? '<a href="'.base_url($row->path_file).'" target="_blank">Lihat File</a>' : '-',
                'catatan'           => $row->catatan_admin ?? '-',
                'rekomendasi'       => $row->rekomendasi ?? '-',
                'tgl_verif'         => $row->verified_at ? IndonesiaTgl($row->verified_at) : '-',
                'tgl_upload'        => $row->uploaded_at ? IndonesiaTgl($row->uploaded_at) : '-',
                'aksi' => $aksi
            ];
        }

        echo json_encode([
            "draw" => intval($this->input->post('draw')),
            "recordsTotal" => $this->datatables_custom->count_all(),
            "recordsFiltered" => $this->datatables_custom->count_filtered(),
            "data" =>$data
        ]);
    }

    public function get($getId)
    {
        echo json_encode($this->mcsp->get_by_id('mcsp_upload', ['id_upload' => $getId]));
    }


    public function hapus($getId)
    {
        $this->mcsp->delete('mcsp_upload', ['id_upload' => $getId]);
        echo json_encode(['status' => true]);
    }


    /** Proses upload file */
    public function upload_file()
    {
        $id_dokumen = $this->input->post('id_dokumen');
        $id_opd     = $this->session->userdata('login_session')['id_opd'];

        $config['upload_path']   = './uploads/mcsp/';
        $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx|jpg|png';
        // $config['max_size']      = 30000; // 30MB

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


