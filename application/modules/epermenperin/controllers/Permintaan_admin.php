<?php defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Permintaan_admin extends MY_Controller
{
    protected $db_ep;

    public function __construct()
    {
        parent::__construct();
        // cek_login();

        if (!cek_akses('akses')) {
            $this->load->view('errors/html/akses_ditolak');
            exit;
        }

        $this->load->model('Db_config_model');
        $this->load->model('epermenperin/Permintaan_admin_model', 'm');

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

        // model core (DB starter_kit) untuk mapping SKPD
        $this->load->model('Admin_model', 'core'); // asumsi ada get_skpd() / get_skpd_by_ids()
    }

    private function json($arr, $code = 200)
    {
        return $this->output
            ->set_status_header($code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($arr));
    }

    public function index()
    {
        $data = ['title' => 'Dashboard Permintaan (Superadmin)'];
        $this->template->load('tmpl/layout', 'epermenperin/permintaan_admin/index', $data);
    }

    public function ajax_list()
    {
        // superadmin harus bisa lihat semua
        $result = $this->m->dt_list_permintaan_all($_POST);

        // mapping skpd (ringkas di list)
        // kita hanya butuh jumlah, jadi tidak wajib mapping di sini

        return $this->json($result);
    }

    public function detail($id_permintaan)
    {
        $id_permintaan = (int)$id_permintaan;
        $header = $this->m->get_permintaan_header($id_permintaan);
        if (!$header) show_error('Permintaan tidak ditemukan');

        // ambil list opd target
        $opd = $this->m->list_opd_target($id_permintaan); // berisi id_skpd + progress ringkas
        $ids = array_values(array_unique(array_map(function($r){ return (int)$r['id_skpd']; }, $opd)));

        // mapping dari DB core starter_kit
        $mapSkpd = $this->core_get_skpd_map($ids);

        foreach ($opd as &$r) {
            $r['nama_skpd'] = $mapSkpd[(int)$r['id_skpd']] ?? ('SKPD#'.$r['id_skpd']);
        }
        unset($r);

        $data = [
            'title'       => 'Detail Permintaan',
            'permintaan'  => $header,
            'opd_targets' => $opd
        ];
        $this->template->load('tmpl/layout', 'epermenperin/permintaan_admin/detail', $data);
    }

    private function core_get_skpd_map($ids)
    {
        // kalau Admin_model kamu belum ada fungsi by_ids, paling aman query langsung ke DB core:
        $ids = array_values(array_filter(array_map('intval', (array)$ids)));
        if (!$ids) return [];

        $rows = $this->db->select('id_skpd, nama_skpd')
            ->from('skpd')
            ->where_in('id_skpd', $ids)
            ->get()->result_array();

        $map = [];
        foreach ($rows as $r) $map[(int)$r['id_skpd']] = (string)$r['nama_skpd'];
        return $map;
    }
}
