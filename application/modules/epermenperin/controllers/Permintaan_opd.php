<?php defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Permintaan_opd extends MY_Controller
{
    /** @var CI_DB_query_builder */
    protected $db_ep;

    public function __construct()
    {
        parent::__construct();
        cek_login();

        $this->load->model('Db_config_model');
        $this->load->model('epermenperin/Permintaan_opd_model', 'm');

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

    private function NC()
    {
        static $inst = null;
        if ($inst) return $inst;

        $this->load->library('Nextcloud_client');

        if (isset($this->nextcloud_client) && is_object($this->nextcloud_client)) {
            return $inst = $this->nextcloud_client;
        }

        $CI =& get_instance();
        if (isset($CI->nextcloud_client) && is_object($CI->nextcloud_client)) {
            return $inst = $CI->nextcloud_client;
        }

        if (class_exists('Nextcloud_client')) {
            return $inst = new Nextcloud_client();
        }

        throw new Exception('Nextcloud_client gagal diinisialisasi.');
    }

    public function index()
    {
        if (!cek_akses('akses')) {
            $this->load->view('errors/html/akses_ditolak');
            return;
        }

        $data = [
            'title' => 'List Permintaan Dokumen (OPD)',
        ];
        $this->template->load('tmpl/dashboard', 'epermenperin/permintaan_opd/index', $data);
    }

    public function ajax_list()
    {
        if (!cek_akses('akses')) {
            echo json_encode(['draw'=>1,'recordsTotal'=>0,'recordsFiltered'=>0,'data'=>[]]);
            return;
        }

        $id_skpd = (int)get_login_skpd();
        if ($id_skpd <= 0) {
            echo json_encode(['draw'=>1,'recordsTotal'=>0,'recordsFiltered'=>0,'data'=>[]]);
            return;
        }

        echo json_encode($this->m->dt_list_permintaan_opd($id_skpd, $_POST));
    }

    public function detail($id_permintaan)
    {
        if (!cek_akses('akses')) {
            $this->load->view('errors/html/akses_ditolak');
            return;
        }

        $id_permintaan = (int)$id_permintaan;
        $id_skpd = (int)get_login_skpd();
        if ($id_skpd <= 0) show_error('Session id_skpd kosong. Pastikan login_session menyimpan id_skpd.');

        $header = $this->m->get_header_for_opd($id_permintaan, $id_skpd);
        if (!$header) show_error('Permintaan tidak ditemukan / bukan untuk OPD ini.');

        $data = [
            'title'        => 'Pemenuhan Dokumen',
            'permintaan'   => $header,
            'id_permintaan'=> $id_permintaan,
        ];

        $this->template->load('tmpl/dashboard', 'epermenperin/permintaan_opd/detail', $data);
    }

    public function ajax_pemenuhan($id_permintaan)
    {
        if (!cek_akses('akses')) {
            echo json_encode(['draw'=>1,'recordsTotal'=>0,'recordsFiltered'=>0,'data'=>[]]);
            return;
        }

        $id_permintaan = (int)$id_permintaan;
        $id_skpd = (int)get_login_skpd();
        if ($id_skpd <= 0) {
            echo json_encode(['draw'=>1,'recordsTotal'=>0,'recordsFiltered'=>0,'data'=>[]]);
            return;
        }

        echo json_encode($this->m->dt_list_pemenuhan($id_permintaan, $id_skpd, $_POST));
    }

    public function allowed($id_pemenuhan)
    {
        if (!cek_akses('akses')) {
            echo json_encode(['status'=>'error','message'=>'Akses ditolak']);
            return;
        }

        $id_pemenuhan = (int)$id_pemenuhan;
        $id_skpd = (int)get_login_skpd();

        $pem = $this->m->get_pemenuhan_owned($id_pemenuhan, $id_skpd);
        if (!$pem) {
            echo json_encode(['status'=>'error','message'=>'Data pemenuhan tidak valid']);
            return;
        }

        $allow = $this->m->get_allowed_ext_by_pemenuhan($id_pemenuhan);

        echo json_encode([
            'status'        => 'success',
            'allowed_ext'   => $allow['ext'] ?? [],
            'allowed_label' => $allow['label'] ?? '-'
        ]);
    }

    public function upload($id_pemenuhan)
    {
        if (!cek_akses('tambah')) {
            echo json_encode(['status'=>'error','message'=>'Akses ditolak']);
            return;
        }

        $id_pemenuhan = (int)$id_pemenuhan;
        $id_skpd = (int)get_login_skpd();
        $uploaded_by = (int)get_login_user_id();

        $pem = $this->m->get_pemenuhan_owned($id_pemenuhan, $id_skpd);
        if (!$pem) {
            echo json_encode(['status'=>'error','message'=>'Data pemenuhan tidak valid']);
            return;
        }

        if (empty($_FILES['files']['name'][0])) {
            echo json_encode(['status'=>'error','message'=>'File belum dipilih']);
            return;
        }

        $nc_folder = trim((string)($pem['nc_folder_target'] ?? ''), '/');
        if ($nc_folder === '') {
            echo json_encode(['status'=>'error','message'=>'Folder target Nextcloud belum diset pada pemenuhan']);
            return;
        }

        if (!$this->NC()->ensure_folder($nc_folder)) {
            echo json_encode(['status'=>'error','message'=>'Gagal menyiapkan folder Nextcloud']);
            return;
        }

        $allow = $this->m->get_allowed_ext_by_pemenuhan($id_pemenuhan);
        $allowedExt = (!empty($allow['ok']) ? ($allow['ext'] ?? []) : []);
        if (!$allowedExt) $allowedExt = ['pdf','xls','xlsx','doc','docx']; // fallback

        $maxSizeKB = 20480; // 20MB
        $tmpDir = FCPATH.'dist/assets/tmp_upload/';
        if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);

        $is_susulan_req = (int)($this->input->post('is_susulan') ? 1 : 0);
        $hasExisting = $this->m->has_active_files($id_pemenuhan);
        $is_susulan = ($hasExisting ? 1 : 0);
        if ($is_susulan_req === 1) $is_susulan = 1;

        $success = [];
        $failed  = [];

        $filesCount = is_array($_FILES['files']['name']) ? count($_FILES['files']['name']) : 0;

        for ($i=0; $i<$filesCount; $i++) {
            $orig = $_FILES['files']['name'][$i] ?? '';
            if ($orig === '') continue;

            $size = (int)($_FILES['files']['size'][$i] ?? 0);
            $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExt, true)) {
                $failed[] = ['file'=>$orig,'error'=>'Ekstensi tidak sesuai. Allowed: '.implode(', ', $allowedExt)];
                continue;
            }

            if ($size > ($maxSizeKB * 1024)) {
                $failed[] = ['file'=>$orig,'error'=>'Ukuran melebihi limit '.round($maxSizeKB/1024,1).'MB'];
                continue;
            }

            $safeName = preg_replace('/[^\w\.\-\(\)\s]+/u', '_', $orig);
            $safeName = trim(preg_replace('/\s+/', ' ', $safeName));
            $prefix = ($is_susulan === 1 ? 'SUSULAN_' : '');
            $safeName = $prefix . date('Ymd_His') . '_' . $safeName;

            $localPath = $tmpDir . bin2hex(random_bytes(6)) . '_' . $safeName;

            if (!move_uploaded_file($_FILES['files']['tmp_name'][$i], $localPath)) {
                $failed[] = ['file'=>$orig,'error'=>'Gagal simpan file sementara'];
                continue;
            }

            $up = $this->NC()->upload($nc_folder, $safeName, $localPath);
            @unlink($localPath);

            if (empty($up['ok'])) {
                $failed[] = ['file'=>$orig,'error'=>($up['error'] ?? 'Upload Nextcloud gagal')];
                continue;
            }

            $remotePath = $up['remote'] ?? null;
            if (!$remotePath) {
                $failed[] = ['file'=>$orig,'error'=>'Remote path kosong'];
                continue;
            }

            $pub = $this->NC()->get_public_url($remotePath);
            $publicUrl = (!empty($pub['ok']) ? ($pub['url'] ?? null) : null);

            $this->m->insert_pemenuhan_file([
                'id_pemenuhan'  => $id_pemenuhan,
                'original_name' => $orig,
                'stored_name'   => $safeName,
                'ext'           => $ext,
                'size_bytes'    => $size,
                'nc_path'       => $remotePath,
                'nc_public_url' => $publicUrl,
                'uploaded_by'   => $uploaded_by,
                'uploaded_at'   => date('Y-m-d H:i:s'),
                'is_active'     => 1,
                'is_susulan'    => $is_susulan,
            ]);

            $success[] = ['file'=>$orig,'remote'=>$remotePath,'public_url'=>$publicUrl];
        }

        if (count($success) > 0) {
            $this->m->touch_pemenuhan_after_upload($id_pemenuhan, $uploaded_by);
        }

        echo json_encode([
            'status'  => (count($success) > 0 ? 'success' : 'error'),
            'message' => 'Upload selesai. Berhasil: '.count($success).', Gagal: '.count($failed),
            'success' => $success,
            'failed'  => $failed
        ]);
    }


    // helper output JSON (biar rapi)
    private function _json_out($arr, $code = 200)
    {
        $this->output
        ->set_status_header($code)
        ->set_content_type('application/json', 'utf-8')
        ->set_output(json_encode($arr));
    }

    public function files($id_pemenuhan)
    {
        if (!cek_akses('akses')) {
            echo json_encode(['status'=>'error','data'=>[]]);
            return;
        }

        $id_pemenuhan = (int)$id_pemenuhan;
        $id_skpd = (int)get_login_skpd();

        $pem = $this->m->get_pemenuhan_owned($id_pemenuhan, $id_skpd);
        if (!$pem) {
            echo json_encode(['status'=>'error','data'=>[]]);
            return;
        }

        $files = $this->m->get_files($id_pemenuhan);
        echo json_encode(['status'=>'success','data'=>$files]);
    }

    public function delete_file($id_file)
    {
        if (!cek_akses('hapus')) {
            echo json_encode(['status'=>'error','message'=>'Akses ditolak']);
        }

        $id_file = (int)$id_file;
        $id_skpd = (int)get_login_skpd();
        $user_id = (int)get_login_user_id();
        $reason  = trim((string)$this->input->post('reason'));

        $file = $this->m->get_file_owned($id_file, $id_skpd);
        if (!$file) {
            echo json_encode(['status'=>'error','message'=>'File tidak ditemukan']);
        }

        // Hapus di Nextcloud
        $del = $this->NC()->delete($file['nc_path']);
        if (empty($del['ok'])) {
            echo json_encode([
                'status'=>'error',
                'message'=>'Gagal hapus file di Nextcloud'
            ]);
        }

        // Soft delete DB
        $this->m->soft_delete_file($id_file, $user_id, $reason);

        echo json_encode([
            'status'=>'success',
            'message'=>'File berhasil dihapus'
        ]);
    }
}
