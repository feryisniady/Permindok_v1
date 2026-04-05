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

        // koneksi DB modul epermenperin (punyamu sudah ada pola ini)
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

        // loader chaining: return value diabaikan
        $this->load->library('Nextcloud_client');

        // normal CI3
        if (isset($this->nextcloud_client) && is_object($this->nextcloud_client)) {
            return $inst = $this->nextcloud_client;
        }

        // fallback via CI instance
        $CI =& get_instance();
        if (isset($CI->nextcloud_client) && is_object($CI->nextcloud_client)) {
            return $inst = $CI->nextcloud_client;
        }

        // fallback manual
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

        $id_skpd = (int) get_login_skpd();
        $result = $this->m->dt_list_permintaan_opd($id_skpd, $_POST);

        echo json_encode($result);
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

        // pastikan permintaan ini memang dikirim ke OPD login
        $header = $this->m->get_header_for_opd($id_permintaan, $id_skpd);
        if (!$header) show_error('Permintaan tidak ditemukan / bukan untuk OPD ini.');

        $data = [
            'title' => 'Pemenuhan Dokumen',
            'permintaan' => $header,
            'id_permintaan' => $id_permintaan
        ];

        $this->template->load('tmpl/layout', 'epermenperin/permintaan_opd/detail', $data);
    }

    public function ajax_pemenuhan($id_permintaan)
    {
        if (!cek_akses('akses')) {
            echo json_encode(['draw'=>1,'recordsTotal'=>0,'recordsFiltered'=>0,'data'=>[]]);
            return;
        }

        $id_permintaan = (int)$id_permintaan;
        $id_skpd = (int)get_login_skpd();

        $result = $this->m->dt_list_pemenuhan($id_permintaan, $id_skpd, $_POST);
        echo json_encode($result);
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

        // pastikan pemenuhan ini milik OPD login
        $pem = $this->m->get_pemenuhan_owned($id_pemenuhan, $id_skpd);
        if (!$pem) {
            echo json_encode(['status'=>'error','message'=>'Data pemenuhan tidak valid']);
            return;
        }

        if (empty($_FILES['files']['name'][0])) {
            echo json_encode(['status'=>'error','message'=>'File belum dipilih']);
            return;
        }

        // target folder nextcloud dari DB (sudah kamu set: LHKPN + (BPK/...))
        // contoh isi: "BPK/2026/Permintaan_4/SKPD_Inspektorat/Rekening_Koran"
        $nc_folder = trim((string)($pem['nc_folder_target'] ?? ''), '/');
        if ($nc_folder === '') {
            echo json_encode(['status'=>'error','message'=>'Folder target Nextcloud belum diset pada pemenuhan']);
            return;
        }

        // pastikan folder ada
        $okFolder = $this->NC()->ensure_folder($nc_folder);
        if (!$okFolder) {
            echo json_encode(['status'=>'error','message'=>'Gagal menyiapkan folder Nextcloud']);
            return;
        }

        $allowed = ['pdf','jpg','jpeg','png','doc','docx','xls','xlsx'];
        $maxSize = 10240; // KB (10MB)

        $success = [];
        $failed  = [];

        $tmpDir = FCPATH.'dist/assets/tmp_upload/';
        if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);

        $filesCount = is_array($_FILES['files']['name']) ? count($_FILES['files']['name']) : 0;

        for ($i=0; $i<$filesCount; $i++) {

            if (!$_FILES['files']['name'][$i]) continue;

            $orig = $_FILES['files']['name'][$i];
            $size = (int)$_FILES['files']['size'][$i];
            $ext  = strtolower(pathinfo($orig, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed, true)) {
                $failed[] = ['file'=>$orig,'error'=>'Tipe file tidak diizinkan'];
                continue;
            }

            if ($size > ($maxSize * 1024)) {
                $failed[] = ['file'=>$orig,'error'=>'Ukuran melebihi limit '.($maxSize/1024).'MB'];
                continue;
            }

            // sanitize nama file
            $safeName = preg_replace('/[^\w\.\-\(\)\s]+/u', '_', $orig);
            $safeName = trim(preg_replace('/\s+/', ' ', $safeName));

            // simpan sementara lokal (karena Nextcloud_client->upload butuh localPath)
            $localPath = $tmpDir . date('YmdHis') . '_' . $i . '_' . $safeName;

            if (!move_uploaded_file($_FILES['files']['tmp_name'][$i], $localPath)) {
                $failed[] = ['file'=>$orig,'error'=>'Gagal simpan file sementara'];
                continue;
            }

            // upload ke Nextcloud
            $up = $this->NC()->upload($nc_folder, $safeName, $localPath);
            @unlink($localPath);

            if (empty($up['ok'])) {
                $failed[] = ['file'=>$orig,'error'=>($up['error'] ?? 'Upload Nextcloud gagal')];
                continue;
            }

            $remotePath = $up['remote']; // contoh: "BPK/.../file.pdf"

            // buat public link (opsional, tapi kamu memang butuh untuk Tim BPK)
            $pub = $this->NC()->get_public_url($remotePath);
            $publicUrl = (!empty($pub['ok']) ? ($pub['url'] ?? null) : null);

            // simpan metadata file ke DB
            $this->m->insert_pemenuhan_file([
                'id_pemenuhan'  => $id_pemenuhan,
                'original_name' => $orig,
                'stored_name'   => $safeName, // di Nextcloud pakai safeName ini
                'ext'           => $ext,
                'size_bytes'    => $size,
                'nc_path'       => $remotePath,
                'nc_public_url' => $publicUrl,
                'uploaded_by'   => $uploaded_by,
                'uploaded_at'   => date('Y-m-d H:i:s'),
                'is_active'     => 1,
            // kalau ada kolom flag susulan:
            // 'is_susulan' => 0,
            ]);

            $success[] = [
                'file' => $orig,
                'remote' => $remotePath,
                'public_url' => $publicUrl
            ];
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

}
