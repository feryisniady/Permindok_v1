<?php defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Dashboard extends MY_Controller
{
    /** @var CI_DB_query_builder */
    protected $db_ep;

    public function __construct()
    {
        parent::__construct();

        // Landing publik: jangan cek_login()
        cek_login();

        $this->load->model('Db_config_model');
        $this->load->model('epermenperin/Rekap_matriks_model', 'm');

        // model core starter_kit (nama tabel skpd ada di DB core)
        $this->load->model('Skpd_model', 'skpd_core');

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

        $this->load->library('Datatables_custom');
    }

   

    public function index()
    {

        $data = [
            'title' => 'Rekap Matriks Pemenuhan Dokumen'
            
        ];

        // Pakai template landing kamu
        $this->template->load('tmpl/dashboard', 'dashboard', $data);
    }

    

    
    public function get_years()
    {
        $years = $this->m->get_years_available();
        echo json_encode(['status'=>'success','data'=>$years]);
    }

    public function ajax_summary()
    {
        $tahun = (int)($this->input->post('tahun') ?: date('Y'));
        $sum = $this->m->get_summary($tahun);
        echo json_encode(['status'=>'success','data'=>$sum]);
    }

    public function ajax_list()
    {
        $post = $this->input->post();
        $result = $this->m->dt_rekap($post);

        $ids = array_column($result['data'], 'id_skpd');
        $map = $this->skpd_core->map_skpd_by_ids($ids);

        foreach ($result['data'] as &$row) {
            $row['nm_skpd'] = $map[(int)$row['id_skpd']] ?? ('SKPD#'.(int)$row['id_skpd']);
        }
        unset($row);

        echo json_encode($result);
    }

    public function ajax_detail_sisa($id_skpd)
    {
        $id_skpd = (int)$id_skpd;
        $rows = $this->m->get_detail_sisa($id_skpd);

        $map = $this->skpd_core->map_skpd_by_ids([$id_skpd]);
        $nama = $map[$id_skpd] ?? ('SKPD#'.$id_skpd);

        echo json_encode(['status'=>'success','nm_skpd'=>$nama,'data'=>$rows]);
    }

    /**
     * Monitoring upload tanpa filter days (fixed <= 5 hari)
     */
    public function ajax_monitoring()
    {
        $post = $this->input->post();
        $result = $this->m->dt_monitoring($post);

        $ids = array_column($result['data'], 'id_skpd');
        $map = $this->skpd_core->map_skpd_by_ids($ids);

        foreach ($result['data'] as &$r) {
            $r['nm_skpd'] = $map[(int)$r['id_skpd']] ?? ('SKPD#'.(int)$r['id_skpd']);
        }
        unset($r);

        echo json_encode($result);
    }
}