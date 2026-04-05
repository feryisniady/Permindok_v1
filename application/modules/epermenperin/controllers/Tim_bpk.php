<?php defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Tim_bpk extends MY_Controller
{
    /** @var CI_DB_query_builder */
    protected $db_ep;

    public function __construct()
    {
        parent::__construct();
        cek_login();

        $this->load->model('Db_config_model');
        $this->load->model('epermenperin/Tim_bpk_model', 'm');

        $db_config = $this->Db_config_model->get_db_config('epermenperin');
        if (!$db_config) show_error('Konfigurasi DB epermenperin tidak ditemukan.');

        $db_conn = [
            'hostname' => $db_config->hostname,
            'username' => $db_config->username,
            'password' => $db_config->password,
            'database' => $db_config->database,
            'dbdriver' => 'mysqli',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production'),
        ];
        $this->db_ep = $this->load->database($db_conn, TRUE);
        $this->m->set_db($this->db_ep);

        $this->load->library('Datatables_custom'); // konsisten
    }

    public function index()
    {
        if (!cek_akses('akses')) {
            $this->load->view('errors/html/akses_ditolak');
            return;
        }

        $data = [
            'title' => 'Monitoring Pemenuhan Dokumen (Tim Verif BPK)',
        ];
        $this->template->load('tmpl/dashboard', 'epermenperin/tim_bpk/index', $data);
    }

    public function ajax_list()
    {
        if (!cek_akses('akses')) {
            echo json_encode(['draw'=>1,'recordsTotal'=>0,'recordsFiltered'=>0,'data'=>[]]);
            return;
        }

        $result = $this->m->dt_list_dokumen($_POST);
        echo json_encode($result);
    }

    public function detail($id_dokumen)
    {
        if (!cek_akses('akses')) {
            $this->load->view('errors/html/akses_ditolak');
            return;
        }

        $id_dokumen = (int)$id_dokumen;
        $dok = $this->m->get_dokumen($id_dokumen);
        if (!$dok) show_error('Dokumen tidak ditemukan.');

        $data = [
            'title' => 'Detail Pemenuhan - '.$dok['nama_dokumen'],
            'dokumen' => $dok,
            'id_dokumen' => $id_dokumen,
        ];
        $this->template->load('tmpl/dashboard', 'epermenperin/tim_bpk/detail', $data);
    }

    public function ajax_detail($id_dokumen)
    {
        if (!cek_akses('akses')) {
            echo json_encode(['draw'=>1,'recordsTotal'=>0,'recordsFiltered'=>0,'data'=>[]]);
            return;
        }

        $id_dokumen = (int)$id_dokumen;
        $rows = $this->m->dt_list_detail_dokumen($id_dokumen, $_POST);

        // inject nama SKPD dari DB core (starter_kit)
        $ids = [];
        foreach (($rows['data'] ?? []) as $r) {
            if (!empty($r['id_skpd'])) $ids[] = (int)$r['id_skpd'];
        }
        $map = $this->get_skpd_map(array_values(array_unique($ids)));

        foreach ($rows['data'] as &$r) {
            $r['nm_skpd'] = $map[(int)$r['id_skpd']] ?? ('SKPD #'.(int)$r['id_skpd']);
        }
        unset($r);

        echo json_encode($rows);
    }

    public function files($id_pemenuhan)
    {
        if (!cek_akses('akses')) {
            echo json_encode(['status'=>'error','data'=>[]]);
            return;
        }

        $id_pemenuhan = (int)$id_pemenuhan;
        $files = $this->m->get_files_by_pemenuhan($id_pemenuhan);
        echo json_encode(['status'=>'success','data'=>$files]);
    }

    /**
     * Ambil mapping id_skpd => nm_skpd dari DB core (starter_kit)
     * NOTE: tabel skpd ada di DB core (default $this->db)
     */
    private function get_skpd_map($ids)
    {
        $out = [];
        if (!$ids) return $out;

        $q = $this->db->select('id_skpd, nm_skpd')
            ->from('skpd')
            ->where_in('id_skpd', $ids)
            ->get()->result_array();

        foreach ($q as $r) {
            $out[(int)$r['id_skpd']] = (string)$r['nm_skpd'];
        }
        return $out;
    }
}
