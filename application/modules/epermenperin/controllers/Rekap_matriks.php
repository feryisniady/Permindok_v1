<?php defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Rekap_matriks extends MY_Controller
{
    /** @var CI_DB_query_builder */
    protected $db_ep;

    public function __construct()
    {
        parent::__construct();

        // Landing publik: jangan cek_login()
        // cek_login();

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

    private function _generate_captcha()
    {
        $alphabet   = '0812113630271212201701234567893110';
        $captcha    = '';
        for ($i = 0; $i < 5; $i++) {
            $captcha .= $alphabet[rand(0, strlen($alphabet) - 1)];
        }

        // Simpan ke session (lowercase untuk validasi fleksibel)
        $this->session->set_userdata('captcha_code', strtolower($captcha));
        return $captcha;
    }

    /** Halaman Beranda Publik MCSP */
    /*public function index()
    {
        $input          = $this->input->post(null, true);
        $_key           = $this->_generate_captcha();
        $tahun  = date('Y');

        $data = [
            'title'     => 'Dashboard Publik MCSP',
            '_key'      => $_key,
            'tahun'     => $tahun,
            'list_area' => $this->mcsp->get_list_area($tahun),
            'rekap'     => $this->mcsp->get_rekap_publik($tahun)
        ];

        $this->load->view('beranda', $data);
    }*/

    public function index()
    {
        $_key   = $this->_generate_captcha();

        $data = [
            'title' => 'Rekap Matriks Pemenuhan Dokumen',
            '_key'   => $_key
        ];

        // Pakai template landing kamu
        // $this->template->load('tmpl/dashboard', 'epermenperin/tmpl/landing', $data);
        $this->load->view('tmpl/landing', $data);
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

    /*public function ajax_list()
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
    }*/

    public function ajax_list()
    {
        $post = $this->input->post();
        $result = $this->m->dt_rekap($post);

        $formatted_data = [];
        $no = (int)($post['start'] ?? 0);

        foreach ($result['data'] as $r) {
            $no++;
            $total = (int)$r->total_diminta;
            $done  = (int)$r->dok_terpenuhi;
            $sisa  = max(0, $total - $done);
            $pct   = ($total > 0) ? round(($done / $total) * 100, 2) : 0;

            // Progress Badge
            $badgeColor = $pct >= 90 ? 'success' : ($pct >= 70 ? 'warning' : 'danger');
            
            // Sisa Button
            $btnSisa = '<span class="badge badge-success" style="padding:8px 14px;border-radius:999px;">Selesai</span>';
            if ($sisa > 0) {
                $btnSisa = '<button class="btn btn-sm btn-primary btnSisa" data-id="'.$r->id_skpd.'">
                                Klik disini <span class="badge badge-danger ml-1">'.$sisa.'</span>
                            </button>';
            }

            $formatted_data[] = [
                'no' => $no,
                'nm_skpd' => $r->nm_skpd ?? 'SKPD #'.$r->id_skpd,
                'total_diminta' => $total,
                'dok_terpenuhi' => $done,
                'sisa' => $btnSisa,
                'progress' => '<span class="badge badge-'.$badgeColor.'" style="padding:8px 14px;border-radius:999px;">'.$pct.' %</span>',
            ];
        }

        $result['data'] = $formatted_data;
        echo json_encode($result);
    }

    /*public function ajax_detail_sisa($id_skpd)
    {
        $id_skpd = (int)$id_skpd;
        $rows = $this->m->get_detail_sisa($id_skpd);

        $map = $this->skpd_core->map_skpd_by_ids([$id_skpd]);
        $nama = $map[$id_skpd] ?? ('SKPD#'.$id_skpd);

        echo json_encode(['status'=>'success','nm_skpd'=>$nama,'data'=>$rows]);
    }*/

    public function ajax_list_sisa()
    {
        $post = $this->input->post();
        $result = $this->m->dt_detail_sisa($post);

        $formatted_data = [];
        $no = (int)($post['start'] ?? 0);

        foreach ($result['data'] as $r) {
            $no++;
            $formatted_data[] = [
                'no' => $no,
                'kode' => $r->kode_permintaan,
                'tahun' => $r->tahun,
                'deadline' => date('d-m-Y', strtotime($r->tgl_deadline)),
                'dokumen' => $r->nama_dokumen,
                'tipe' => $r->tipe_data,
                'status' => '<span class="badge badge-warning">'.$r->status.'</span>'
            ];
        }

        $result['data'] = $formatted_data;
        echo json_encode($result);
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