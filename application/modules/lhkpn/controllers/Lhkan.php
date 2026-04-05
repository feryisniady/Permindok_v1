<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Lhkan extends MY_Controller 
{

    public function __construct() {
        parent::__construct();

        $this->load->model('Admin_model', 'admin');
        $this->load->model('Role_model', 'role');
        $this->load->model('Menu_model', 'menu');
        $this->load->model('lhkpn/Konfigurasi_model', 'konfigurasi');
        $this->load->model('Db_config_model');

        $this->load->model('Lhkan_model', 'lhkan');
        $this->load->model('Response_model', 'response');
        

        // koneksi DB dinamis untuk MCSP KPK
        $db_config = $this->Db_config_model->get_db_config('sitemanapip_lokal');
        if (!$db_config) show_error('Konfigurasi DB LHKPN tidak ditemukan.');

        $db_conn = [
            'hostname' => $db_config->hostname,
            'username' => $db_config->username,
            'password' => $db_config->password,
            'database' => $db_config->database,
            'dbdriver' => 'mysqli',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production')
        ];
        $this->db_lhkpn = $this->load->database($db_conn, TRUE);
        $this->lhkan->set_db($this->db_lhkpn);

        $this->load->library('Datatables_custom');

        // Ambil konfigurasi dari config.php
        $this->nextcloud_url        = $this->config->item('nextcloud_url') . 'fery/LHKPN/';
        $this->nextcloud_username   = $this->config->item('nextcloud_username');
        $this->nextcloud_password   = $this->config->item('nextcloud_password');
    }

    private function _proxy_stream_url($url)
    {
        // stream proxy untuk URL public (nextcloud)
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_HEADER => true,
        ]);

        $resp = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $hdrSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        if ($http != 200 || $resp === false) {
            show_error('Gagal membuka file public URL.');
        }

        $headers = substr($resp, 0, $hdrSize);
        $body    = substr($resp, $hdrSize);

        // ambil content-type
        $ctype = 'application/octet-stream';
        if (preg_match('/Content-Type:\s*([^\r\n]+)/i', $headers, $m)) {
            $ctype = trim($m[1]);
        }

        header('Content-Type: '.$ctype);
        header('Content-Disposition: inline');
        echo $body;
        exit;
    }

    private function _extract_gdrive_id($url)
    {
        $id = '';
        if (preg_match('/open\\?id=([^&]+)/', $url, $m)) $id = $m[1];
        else if (preg_match('~/file/d/([^/]+)/~', $url, $m)) $id = $m[1];
        else if (preg_match('/[\\?&]id=([^&]+)/', $url, $m)) $id = $m[1];

        $id = trim($id);
        return $id !== '' ? $id : null;
    }

    private function _detect_file_type($url)
    {
        $u = strtolower($url);
        if (preg_match('/\\.pdf($|\\?)/', $u)) return 'pdf';
        if (preg_match('/\\.(jpg|jpeg|png|gif|webp)($|\\?)/', $u)) return 'image';
        return 'other';
    }

    private function _btn_view_download($viewUrl, $downloadUrl, $type)
    {
        $viewUrl        = htmlspecialchars($viewUrl);
        $downloadUrl    = htmlspecialchars($downloadUrl);
        $type           = htmlspecialchars($type);

        return '
        <button class="btn btn-success btn-sm view-file" data-url="'.$viewUrl.'" data-type="'.$type.'">
        <i class="fas fa-eye"></i> View
        </button>
        <a href="'.$downloadUrl.'" target="_blank" class="btn btn-primary btn-sm">
        <i class="fas fa-download"></i> Download
        </a>
        ';
    }

    /*FUNGSI START UPLOAD KE NEXTCLOUD*/

    private function nc_base()
    {
        // config nextcloud_url = https://ruangdata.../remote.php/dav/files/
        return rtrim($this->nextcloud_url, '/') . '/' . $this->nextcloud_username . '/';
    }

    private function nc_url($path = '', $isFolder = true)
    {
        $path = trim($path, '/');
        $parts = $path === '' ? [] : explode('/', $path);
        $parts = array_map('rawurlencode', $parts);

        $url = rtrim($this->nextcloud_url, '/') . '/';
        if ($parts) $url .= implode('/', $parts);
        if ($isFolder) $url .= '/';

        return $url;
    }

    private function nc_exists($relativePath)
    {
        $url = $this->nc_url($relativePath, true);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_USERPWD => $this->nextcloud_username . ":" . $this->nextcloud_password,
            CURLOPT_CUSTOMREQUEST => "PROPFIND",
            CURLOPT_HTTPHEADER => ["Depth: 0"],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_TIMEOUT => 20,
        ]);

        $resp = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        // Debug cepat kalau perlu:
        // log_message('error', "NC_EXISTS url={$url} http={$http} err={$err}");

        return ($http == 207);
    }

    private function get_nextcloud_files($folder = "/LHKPN") {
        $url = $this->nextcloud_url . $folder;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $this->nextcloud_username . ":" . $this->nextcloud_password);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PROPFIND");
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Depth: 1",
            "OCS-APIREQUEST: true"
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return $this->parse_nextcloud_response($response);
    }

    private function parse_nextcloud_response($xml) {
        $files = [];
        $xml = simplexml_load_string($xml);
        $ns = $xml->getNamespaces(true);

        foreach ($xml->children($ns['d']) as $response) {
            $href = (string) $response->href;
            $propstat = $response->propstat->prop;

            $content_type = isset($propstat->{"{DAV:}resourcetype"}->collection) ? 'folder' : 'file';
            $size = isset($propstat->{"{DAV:}getcontentlength"}) ? (int) $propstat->{"{DAV:}getcontentlength"} : 0;

            $files[] = [
                'name' => basename($href),
                'path' => $href,
                'type' => $content_type,
                'size' => $size
            ];
        }

        return $files;
    }

    public function buat_folder()
    {
        // $this->load->view('lhkpn/lhkpn/lhkpn_folder_test');
        // $this->template->load('tmpl/dashboard', 'lhkpn/lhkpn/lhkpn_folder_test');
    }

    /*END FUNGSI NEXTCLOUD*/

    public function index() {
        $data = [
            'title' => "Data Responden"
        ];

        $this->template->load('tmpl/dashboard', 'lhkpn/lhkpn/data', $data);
    }


    public function get_data()
    {
        if (!$this->input->is_ajax_request()) show_404();

        $config = [
            'table'  => 'tbl_response r',
            'select' => 'r.*',
            // urutan kolom sesuai tampilan datatable kamu
            'column_order'  => [null, 'r.nip_response', 'r.satuan_kerja', 'r.status', null, null],
            'column_search' => ['r.nip_response', 'r.nm_response', 'r.satuan_kerja', 'r.status'],
            'order'         => ['r.id_response' => 'DESC'],
            'database'      => $this->db_lhkpn, // PENTING: DB dinamis module LHKPN
        ];

        $this->datatables_custom->initialize($config);
        $list = $this->datatables_custom->get_data();

        $data = [];
        $no = intval($this->input->post('start')) + 1;

        $total_files = 0;
        $file_ada = 0;
        $file_hilang = 0;
        $file_tidak_ada = 0;

        foreach ($list as $row) {
            // karena DT_custom biasa return object
            $nip  = (string)($row->nip_response ?? '');
            $nama = (string)($row->nm_response ?? '');
            $satker = !empty($row->satuan_kerja) ? $row->satuan_kerja : '(Tidak diketahui)';
            $status = !empty($row->status) ? $row->status : 'N/A';

            $nip_info = '<strong>'.htmlspecialchars($nip).'</strong><br><small>'.htmlspecialchars($nama).'</small>';

            // ===== File Resolver (simple + konsisten) =====
            $public_url = trim((string)($row->public_url ?? ''));
            $file_spt   = trim((string)($row->file_spt ?? ''));
            $file_path  = trim((string)($row->file_path ?? ''));

            $file_status = '<span class="badge badge-danger"><i class="fas fa-times-circle"></i> Tidak Ada</span>';
            $aksi_file = '<button class="btn btn-warning btn-sm upload-file" data-id="'.(int)$row->id_response.'">
            <i class="fas fa-upload"></i> Upload File
            </button>';

            $view_url       = '';
            $download_url   = '';
            $file_type      = 'other';

            // 1) public_url (Nextcloud/public link) => dianggap ada
            if ($public_url !== '') {
                $total_files++;
                $view_url       = $public_url;
                $download_url   = $public_url;

                $file_status    = '<span class="badge badge-success"><i class="fas fa-check-circle"></i> File Ada</span>';
                $aksi_file      = '<a href="' . $view_url . '" target="_blank" class="btn btn-success btn-sm">View</a>';
                $file_ada++; // Tambah file ada
            }
            // 2) google drive link
            else if ($file_spt !== '' && strpos($file_spt, 'drive.google.com') !== false) {
                $total_files++;
                $file_id = str_replace("https://drive.google.com/open?id=", "", $file_spt);

                if ($file_id) {
                    $view_url = "https://drive.google.com/file/d/".$file_id."/view";
                    $download_url = "https://drive.google.com/uc?export=download&id=".$file_id;

                    // $file_type = 'pdf';
                    $file_status = '<span class="badge badge-success"><i class="fas fa-check-circle"></i> File Ada</span>';
                    $aksi_file = '<a href="' . $view_url . '" target="_blank" class="btn btn-success btn-sm">View</a> 
                    <a href="' . $download_url . '" target="_blank" class="btn btn-primary btn-sm">Download</a>';
                    $file_ada++; // Tambah file ada

                } else {
                    $file_status = '<span class="badge badge-warning"><i class="fas fa-exclamation-triangle"></i> Link Invalid</span>';
                    $file_hilang++;
                }
            }
            // 3) lokal (file_path atau file_spt)
            else if ($file_path !== '' || $file_spt !== '') {
                $total_files++;

                if ($file_path === '' && $file_spt !== '') {
                    $file_path = 'dist/assets/spt_file/'.$file_spt;
                }

                $full_path = FCPATH . ltrim($file_path, '/');
                if (is_file($full_path)) {
                    $view_url = base_url(ltrim($file_path, '/'));
                    $download_url = $view_url;
                    // $file_type = $this->_detect_file_type($view_url);

                    $file_status = '<span class="badge badge-success"><i class="fas fa-check-circle"></i> File Ada</span>';
                    $aksi_file = '<a href="' . $view_url . '" target="_blank" class="btn btn-success btn-sm">View</a> 
                    <a href="' . $download_url . '" target="_blank" class="btn btn-primary btn-sm">Download</a>';
                    $file_ada++; // Tambah file ada

                } else {
                    $file_status = '<span class="badge badge-warning"><i class="fas fa-exclamation-triangle"></i> File Hilang</span>';
                    $aksi_file = '<button class="btn btn-warning btn-sm upload-file" data-id="'.(int)$row->id_response.'">
                    <i class="fas fa-upload"></i> Upload Ulang
                    </button>';
                    $file_hilang++;
                }
            }
            else {
                $file_tidak_ada++;
            }

            $data[] = [
                'no'    => $no++,
                'nip_info'  => $nip_info,
                'satker'    => htmlspecialchars($satker),
                'status'    => htmlspecialchars($status),
                'file_status'   => $file_status,
                'aksi_file'     => $aksi_file
            ];
        }

        echo json_encode([
            "draw" => intval($this->input->post('draw')),
            "recordsTotal" => $this->datatables_custom->count_all(),
            "recordsFiltered" => $this->datatables_custom->count_filtered(),
            "data" => $data,

            // summary cards
            "total_files" => $total_files,
            "file_ada" => $file_ada,
            "file_hilang" => $file_hilang,
            "file_tidak_ada" => $file_tidak_ada,
        ]);
    }


    public function view_file($id_response)
    {
        $id = (int)$id_response;
        if ($id <= 0) show_404();

        // ambil row dari DB modul
        $row = $this->db_lhkpn
        ->select('id_response, public_url, file_path, file_spt')
        ->from('tbl_response')
        ->where('id_response', $id)
        ->get()->row();

        if (!$row) show_404();

        // prioritas: public_url (nextcloud) -> proxy
        if (!empty($row->public_url)) {
            $this->_proxy_stream_url($row->public_url);
            return;
        }

        // lokal
        $path = '';
        if (!empty($row->file_path)) $path = $row->file_path;
        else if (!empty($row->file_spt)) $path = 'dist/assets/spt_file/'.$row->file_spt;

        $full = FCPATH . ltrim($path, '/');
        if (!is_file($full)) show_404();

        $mime = function_exists('mime_content_type') ? mime_content_type($full) : 'application/octet-stream';
        header('Content-Type: '.$mime);
        header('Content-Length: '.filesize($full));
        header('Content-Disposition: inline; filename="'.basename($full).'"');
        readfile($full);
        exit;
    }

    
    public function tambah() {
        $this->load->library('upload');

        // Validasi input kosong di server
        if (!$this->input->post('nip_response') || !$this->input->post('nm_response') || 
            !$this->input->post('status')) 
        {
            echo json_encode(["status" => "error", "message" => "Semua kolom harus diisi!"]);
            return;
        }

        // Validasi panjang NIP (Harus 18 karakter)
        if (strlen($this->input->post('nip_response')) !== 18) {
            echo json_encode(["status" => "error", "message" => "NIP harus memiliki 18 karakter!"]);
            return;
        }

        // **Cek apakah user telah mengupload file**
        if (empty($_FILES['file_spt']['name'])) {
            echo json_encode(["status" => "error", "message" => "File SPT wajib diunggah!"]);
            return;
        }

        // Konfigurasi upload file
        $config['upload_path'] = './dist/assets/spt_file/';
        $config['allowed_types'] = 'jpg|jpeg|png|pdf';
        $config['max_size'] = 2048;
        $this->upload->initialize($config);

        // Proses upload file
        if (!$this->upload->do_upload('file_spt')) {
            echo json_encode(["status" => "error", "message" => strip_tags($this->upload->display_errors())]);
            return;
        }

        // Ambil nama file yang berhasil diunggah
        $fileData = $this->upload->data();
        $file_spt = $fileData['file_name'];
        $filePath = $fileData['full_path'];

        // Upload ke Nextcloud
        $upload_result = $this->upload_to_nextcloud($filePath, $file_spt);

        // Buat Public Link Otomatis
        $public_link = $this->create_public_link('/LHKPN/'.$file_spt);

        $c_date = date("Y-m-d H:i:s");

        // Simpan ke database
        $data = [
            'nip_response'  => $this->input->post('nip_response'),
            'nm_response'   => $this->input->post('nm_response'),
            'jabatan'         => $this->input->post('jabatan_response'),
            'unit_kerja'      => $this->input->post('unker_response'),
            'satuan_kerja'    => $this->input->post('satker_response'),
            'status'        => $this->input->post('status'),
            'file_spt'      => $file_spt,
            'file_path'     => $this->nextcloud_url.$file_spt,
            'public_url'    => $public_link,
            'tahun'           => date('Y'),
            'created_at'      => date('Y-m-d H:i:s')
        ];

        $insert = $this->db_lhkpn->insert('tbl_response', $data);

        if ($insert) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menyimpan data"]);
        }
    }

    public function getPegawai($getId)
    {
        $query = $this->admin->getPegawai($id);
        output_json($query);
    }

    public function get_matriks_laporan()
    {
        header('Content-Type: application/json');

        $draw        = (int) ($this->input->post('draw') ?? 1);
        $limit       = (int) ($this->input->post('length') ?? 10);
        $start       = (int) ($this->input->post('start') ?? 0);
        $searchValue = $this->input->post('search')['value'] ?? '';
        $orderColumn = $this->input->post('order')[0]['column'] ?? 0;
        $orderDir    = $this->input->post('order')[0]['dir'] ?? 'ASC';

        $list          = $this->lhkan->get_matriks_laporan($limit, $start, $searchValue, $orderColumn, $orderDir);
        $totalData     = $this->lhkan->countAllMatriks();
        $totalFiltered = $this->lhkan->countFilteredMatriks($searchValue);

        $data = [];
        $no = $start + 1;

        foreach ($list as $row) {

            $satker = trim((string)($row['mst_satker'] ?? ''));
            if ($satker === '' || strtolower($satker) === 'null') {
                $satker = 'TIDAK DIKETAHUI';
            }

            $totalPegawai = (int)($row['total_pegawai'] ?? 0);
            $totalLapor   = (int)($row['total_laporan'] ?? 0);
            $belumLapor   = $totalPegawai - $totalLapor;
            if ($belumLapor < 0) $belumLapor = 0;

            if ($belumLapor > 0) {
                $url = base_url('belum_lapor?satker=' . rawurlencode($satker));
                $belumLaporHtml = 
                '<a href="'.$url.'" class="btn btn-primary">
                Klik disini <span class="badge badge-danger">'.$belumLapor.'</span>
                </a>';
            } else {
                $belumLaporHtml = '<span class="badge badge-success px-3 py-2" style="font-size:13px;">0</span>';
            }

            $data[] = [
                'no'            => $no++,
                'mst_satker'    => htmlspecialchars($satker, ENT_QUOTES, 'UTF-8'),
                'total_pegawai' => $totalPegawai,
                'total_laporan' => $totalLapor,
                'belum_laporan' => $belumLaporHtml,
            ];
        }

        echo json_encode([
            'draw'            => $draw,
            'recordsTotal'    => (int)$totalData,
            'recordsFiltered' => (int)$totalFiltered,
            'data'            => $data
        ]);
    }

    public function pegawai_belum_lapor()
    {
        $satker = $this->input->get('satker', true);
        $satker = urldecode((string)$satker);
        $satker = trim($satker);

        if ($satker === '' || strtolower($satker) === 'null') {
            $satker = 'Tidak diketahui';
        }

        // satker kosong / tidak diketahui -> kita filter pegawai yang satker NULL/kosong
        $this->db_lhkpn->select("c.mst_satker, c.mst_unit, c.nip, c.nm_pegawai");
        $this->db_lhkpn->from("tbl_simpeg c");

        // join response by nip (lebih aman dari id_simpeg yang belum kamu simpan di tbl_response)
        $this->db_lhkpn->join(
            "tbl_response r",
            "c.nip = r.nip_response AND r.tahun = ".(int)date('Y'),
            "left"
        );

        if ($satker === 'Tidak diketahui') {
            $this->db_lhkpn->group_start();
            $this->db_lhkpn->where("c.mst_satker IS NULL", null, false);
            $this->db_lhkpn->or_where("TRIM(c.mst_satker) = ''", null, false);
            $this->db_lhkpn->group_end();
        } else {
            $this->db_lhkpn->where("c.mst_satker", $satker);
        }

        // belum punya response tahun ini
        $this->db_lhkpn->where("r.id_response IS NULL", null, false);

        $pegawai = $this->db_lhkpn->get()->result_array();

        $data = [
            'title'   => "Pegawai Belum Lapor",
            'pegawai' => $pegawai,
            'satker'  => $satker,
        ];

        $this->template->load('tmpl/dashboard','lhkpn/lhkpn/pegawai_belum_lapor', $data);
    }

    /*public function pegawai_belum_lapor()
    {
        $satker = trim(urldecode((string)$this->input->get('satker', true)));
        $tahun_ini = (int)date('Y');

        $db = $this->db_lhkpn;

        $db->select("
            c.nip,
            c.nm_pegawai,
            c.mst_satker,
            COALESCE(NULLIF(TRIM(c.mst_unit),''),'Tidak Diketahui') as mst_unit
            ");

        $db->from("tbl_simpeg c");

        $db->join(
            "tbl_response r",
            "c.nip = r.nip_response AND r.tahun = ".$db->escape($tahun_ini),
            "left"
        );

        // Filter satker
        if ($satker === '' || strtolower($satker) === 'null' || $satker === 'TIDAK DIKETAHUI') {

            $db->group_start();
            $db->where("c.mst_satker IS NULL", null, false);
            $db->or_where("TRIM(c.mst_satker) = ''", null, false);
            $db->group_end();

            $satker_label = 'TIDAK DIKETAHUI';

        } else {

            $db->where("c.mst_satker", $satker);
            $satker_label = $satker;

        }

        $db->where("c.is_active", 1);
        $db->where("r.nip_response IS NULL");

        $db->order_by("c.mst_unit", "ASC");
        $db->order_by("c.nm_pegawai", "ASC");

        $pegawai = $db->get()->result_array();

        $data = [
            'title'   => "Pegawai Belum Lapor - ".$satker_label,
            'pegawai' => $pegawai,
            'satker'  => $satker_label,
            'tahun'   => $tahun_ini
        ];

        $this->template->load(
            'tmpl/dashboard',
            'lhkpn/lhkpn/pegawai_belum_lapor',
            $data
        );
    }*/

    /*Endpoint SIMPEG*/
    public function check_nip()
    {

        $nip = $this->input->get('nip', true);
        $res = simpeg_check_nip($nip);

        header('Content-Type: application/json');
        if ($res['ok']) {
            echo json_encode(['status'=>'success'] + $res);
        } else {
            echo json_encode(['status'=>'error','message'=>$res['message']]);
        }
    }
    /*END*/

    public function refresh_simpeg()
    {
        $token = 'a5063009f15c903897deada6f2028e3e';
        $sync_key = date('YmdHis'); // contoh: 20260130082826

        $this->load->helper('simpeg');
        $pegawai = simpeg_get_all_pegawai($token);

        // UPSERT data baru
        $affected = $this->lhkan->sync_tbl_simpeg($pegawai, $sync_key);

        // HAPUS pegawai lama yang tidak ikut sync kali ini
        $this->db_lhkpn->where('sync_key IS NULL', null, false);
        $this->db_lhkpn->or_where('sync_key <>', $sync_key);
        $this->db_lhkpn->delete('tbl_simpeg');

        echo json_encode([
            'ok'        => true,
            'message'   => 'Sinkronisasi SIMPEG selesai',
            'affected'  => $affected,
            'total_api' => count($pegawai),
            'sync_key'  => $sync_key
        ]);
    }

    private function normalize_satker($satker)
    {
        $satker = trim((string)$satker);

        if ($satker === '' || $satker === '-' || strtolower($satker) === 'null') {
            return 'TIDAK DIKETAHUI';
        }

        return $satker;
    }

    public function get_matriks_json()
    {
        $rows = $this->lhkan->get_matriks_laporan();
        echo json_encode(['ok' => true, 'data' => $rows]);
    }

    private function upload_to_nextcloud($filePath, $fileName) {
        $ch = curl_init();
        $url = $this->nextcloud_url . $fileName; // Lokasi tujuan di Nextcloud

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $this->nextcloud_username . ":" . $this->nextcloud_password);
        curl_setopt($ch, CURLOPT_PUT, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_INFILE, fopen($filePath, 'r'));
        curl_setopt($ch, CURLOPT_INFILESIZE, filesize($filePath));

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($http_code == 201 || $http_code == 204);
    }

    public function list_files() {

        $data['title'] = "Data Ruangdata";
        $data['files'] = $this->lhkan->get_uploaded_files();

        $this->template->load('tmpl/dashboard','lhkpn/lhkpn/lhkpn_list', $data);
    }

    public function delete($id) {
        // $this->load->model('Lhkpn_model');
        $file = $this->db->get_where('lhkpn_files', ['id' => $id])->row();

        if ($file) {
            $delete_result = $this->delete_from_nextcloud($file->file_name);
            if ($delete_result) {
                $this->db->delete('lhkpn_files', ['id' => $id]);
                redirect('lhkpn/list_files');
            } else {
                echo "Gagal menghapus file dari Nextcloud";
            }
        } else {
            echo "File tidak ditemukan";
        }
    }

    private function delete_from_nextcloud($fileName) {
        $ch = curl_init();
        $url = $this->nextcloud_url . $fileName;

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $this->nextcloud_username . ":" . $this->nextcloud_password);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($http_code == 204 || $http_code == 200);
    }

    /**
    * Fungsi untuk membuat public link otomatis setelah file diupload ke Nextcloud
    */
    private function create_public_link($file_path) {
        $api_url = "https://ruangdata.sampangkab.go.id/ocs/v2.php/apps/files_sharing/api/v1/shares";
        $data = [
            'path' => $file_path,
            'shareType' => 3, // Public link
            'permissions' => 1 // Read-only
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_USERPWD, $this->nextcloud_username . ":" . $this->nextcloud_password);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['OCS-APIREQUEST: true']);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // Debugging: Simpan response API ke log file
        file_put_contents('./logs/nextcloud_api_log.txt', "Response Code: $http_code\nResponse: $response\n", FILE_APPEND);

        // Parsing response XML untuk mendapatkan public URL
        $xml = simplexml_load_string($response);
        return ($xml->meta->status == 'ok') ? (string) $xml->data->url : false;
    }

    public function create_folder()
    {
        $data = json_decode(file_get_contents("php://input"), true);
        $path = trim($data['folder_name'] ?? '');

        if ($path === '') {
            echo json_encode(['status'=>'error','message'=>'Nama folder kosong']);
            return;
        }

        $segments = explode('/', trim($path, '/'));
        $current  = '';

        foreach ($segments as $seg) {
            $current = trim($current . '/' . $seg, '/');
            $url = $this->nc_url($current, true);

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_USERPWD => $this->nextcloud_username . ':' . $this->nextcloud_password,
                CURLOPT_CUSTOMREQUEST => 'MKCOL',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HEADER => true,
                CURLOPT_TIMEOUT => 20,
            ]);

            curl_exec($ch);
            $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            // 201 = created
            // 405 / 409 = already exists
            if (!in_array($http, [201, 405, 409])) {
                echo json_encode([
                    'status'=>'error',
                    'message'=>"Gagal membuat folder {$current} (HTTP {$http})"
                ]);
                return;
            }
        }

        echo json_encode([
            'status'=>'success',
            'message'=>"Folder siap digunakan: {$path}"
        ]);
    }

    public function upload_to_folder()
    {
        $folder = trim($this->input->post('folder') ?? ''); // misal: "2026/DINAS PENDIDIKAN"

        $config['upload_path']   = './dist/assets/spt_file/';
        $config['allowed_types'] = 'pdf|jpg|jpeg|png';
        $config['max_size']      = 10240;
        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file')) {
            echo json_encode(['status'=>'error','message'=>$this->upload->display_errors('','')]);
            return;
        }

        $fileData = $this->upload->data();
        $localPath = $fileData['full_path'];
        $fileName  = $fileData['file_name'];

        $this->load->helper('nextcloud');

        // 1) ensure folder (kalau folder kosong, berarti upload ke base folder langsung)
        $okFolder = true;
        if ($folder !== '') {
            $okFolder = nc_ensure_folder(
                $this->config->item('nextcloud_dav_base'),
                $this->config->item('nextcloud_username'),
                $this->config->item('nextcloud_password'),
                $this->config->item('nextcloud_base_folder'),
                $folder
            );
        }

        if (!$okFolder) {
            echo json_encode(['status'=>'error','message'=>'Gagal menyiapkan folder Nextcloud']);
            return;
        }

        // 2) remote path
        $remotePath = ($folder !== '')
        ? trim($folder,'/') . '/' . $fileName
        : $fileName;

        // 3) PUT
        $res = nc_put_file(
            $this->config->item('nextcloud_dav_base'),
            $this->config->item('nextcloud_username'),
            $this->config->item('nextcloud_password'),
            $this->config->item('nextcloud_base_folder'),
            $remotePath,
            $localPath
        );

        if (!$res['ok']) {
            echo json_encode(['status'=>'error','message'=>'Gagal upload Nextcloud. HTTP: '.$res['http'].' '.$res['err']]);
            return;
        }

        // 4) simpan metadata + bikin public link (path harus sesuai struktur Nextcloud user)
        $baseFolder = trim($this->config->item('nextcloud_base_folder'),'/');
        $ncFilePath = '/' . $baseFolder . '/' . trim($remotePath,'/'); // untuk OCS share path

        $publicUrl = $this->create_public_link($ncFilePath);

        // contoh simpan: (sesuaikan field tabelmu)
        $this->lhkan->save_file_metadata($fileName, $ncFilePath, $publicUrl);

        echo json_encode(['status'=>'success','message'=>'Upload berhasil','public_url'=>$publicUrl]);
    }

    /*public function get_folders()
    {
            // tampilkan isi root user (Depth:1)
        $url = rtrim($this->nextcloud_url, '/') . '/' . $this->nextcloud_username . '/';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_USERPWD => $this->nextcloud_username . ":" . $this->nextcloud_password,
            CURLOPT_CUSTOMREQUEST => "PROPFIND",
            CURLOPT_HTTPHEADER => ["Depth: 1"],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
        ]);

        $response = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http != 207 || !$response) {
            echo json_encode(["folders"=>[], "error"=>"PROPFIND gagal HTTP ".$http]);
            return;
        }

        $xml = simplexml_load_string($response);
        $xml->registerXPathNamespace('d', 'DAV:');

        $folders = [];
        $hrefs = $xml->xpath('//d:response/d:href');

        foreach ($hrefs as $href) {
            $name = urldecode(basename(trim((string)$href, '/')));
            if ($name && $name !== $this->nextcloud_username) {
                $folders[] = $name;
            }
        }

            // buang item pertama (biasanya root itu sendiri)
        $folders = array_values(array_unique($folders));

        echo json_encode(["folders"=>$folders]);
    }*/

    public function get_folders()
    {
        header('Content-Type: application/json; charset=utf-8');

        $base = rtrim($this->config->item('nextcloud_url'), '/') . '/'; // .../remote.php/dav/files/
        $user = trim($this->config->item('nextcloud_username'));
        $pass = (string) $this->config->item('nextcloud_password');
        $rootFolder = trim((string)$this->config->item('nextcloud_folder'), '/'); // contoh: LHKPN

        $url = $base . rawurlencode($user) . '/' . ($rootFolder ? rawurlencode($rootFolder) . '/' : '');

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_USERPWD        => $user . ":" . $pass,
            CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
            CURLOPT_CUSTOMREQUEST  => "PROPFIND",
            CURLOPT_HTTPHEADER     => [
                "Depth: 1",
                "Accept: application/xml",
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_ENCODING       => "",
            CURLOPT_SSL_VERIFYPEER => false, // testing dulu
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);

        $body = curl_exec($ch);
        $err  = curl_error($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false) {
            echo json_encode(["folders"=>[], "error"=>"cURL error: ".$err, "debug_url"=>$url]);
            return;
        }

        if ($http != 207) {
            echo json_encode([
                "folders"=>[],
                "error"=>"PROPFIND gagal HTTP ".$http,
                "debug_url"=>$url,
                "raw_head"=>substr(trim($body), 0, 300),
            ]);
            return;
        }

        // bersihkan BOM/whitespace
        $xmlStr = ltrim($body);

        // parse pakai DOMDocument (lebih tahan banting daripada SimpleXML)
        libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->preserveWhiteSpace = false;

        // LIBXML_PARSEHUGE biar kuat untuk XML besar
        $ok = $dom->loadXML($xmlStr, LIBXML_NONET | LIBXML_PARSEHUGE);

        if (!$ok) {
            $errs = libxml_get_errors();
            $msg = [];
            foreach ($errs as $e) {
                $msg[] = trim($e->message) . " (line {$e->line}, col {$e->column})";
            }
            libxml_clear_errors();

            // debug head+tail biar ketahuan ada karakter aneh / entity invalid
            echo json_encode([
                "folders"   => [],
                "error"     => "DOM parse error: " . implode("; ", $msg),
                "debug_url" => $url,
                "len"       => strlen($xmlStr),
                "head"      => substr($xmlStr, 0, 500),
                "tail"      => substr($xmlStr, -500),
            ]);
            return;
        }

        $xp = new DOMXPath($dom);
        $xp->registerNamespace('d', 'DAV:');

        $responses = $xp->query('//d:response');
        $folders = [];

        foreach ($responses as $resp) {
            $hrefNode = $xp->query('./d:href', $resp)->item(0);
            if (!$hrefNode) continue;

            $href = $hrefNode->nodeValue;
            $name = urldecode(basename(trim($href, '/')));

            // skip root folder itu sendiri
            if ($name === '' || strtoupper($name) === strtoupper($rootFolder)) continue;

            // pastikan ini collection (folder)
            $isCollection = $xp->query('.//d:resourcetype/d:collection', $resp);
            if ($isCollection && $isCollection->length > 0) {
                $folders[] = $name;
            }
        }

        $folders = array_values(array_unique($folders));

        echo json_encode([
            "folders" => $folders,
            "count"   => count($folders),
            "debug_url" => $url
        ]);
    }

    public function get_batas_waktu()
    {
        $result = $this->lhkan->get_batas_waktu();

        if ($result) {
            echo json_encode(['batas_waktu' => $result->batas_waktu]);
        } else {
            echo json_encode(['batas_waktu' => null]);
        }
    }

    public function get_deadline()
    {
        $query = $this->db_lhkpn->select('deadline')->from('tbl_pelaporan_lhkpn')->order_by('id', 'DESC')->limit(1)->get();
        $result = $query->row();

        if ($result) {
            echo json_encode(['deadline' => $result->deadline]);
        } else {
            echo json_encode(['deadline' => null]);
        }
    }




}
