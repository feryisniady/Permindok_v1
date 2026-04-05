<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Permintaan extends MY_Controller
{
    /** @var CI_DB_query_builder */
    protected $db_permintaan;

    public function __construct()
    {
        parent::__construct();
        cek_login();

        $this->load->model('Permintaan_model', 'permintaan');
        $this->load->model('Db_config_model');

        // koneksi DB dinamis epermenperin
        $db_config = $this->Db_config_model->get_db_config('epermenperin');
        if (!$db_config) show_error('Konfigurasi DB e-Permenperin tidak ditemukan.');

        $db_conn = [
            'dsn'      => '',
            'hostname' => $db_config->hostname,
            'username' => $db_config->username,
            'password' => $db_config->password,
            'database' => $db_config->database,
            'dbdriver' => 'mysqli',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production'),
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'save_queries' => TRUE
        ];

        $this->db_permintaan = $this->load->database($db_conn, TRUE);
        $this->permintaan->set_db($this->db_permintaan);

        $this->load->library('Datatables_custom');
        $this->load->library('Nextcloud_client'); // dipakai saat create()

        // folder root template master (yang sudah kamu pakai)
        $this->nc_template_root = 'TEMPLATE_BPK/MASTER_DOKUMEN';
    }

    /* =========================
       VIEW
       ========================= */
       public function index()
       {
        $data = ['title' => 'Permintaan Dokumen (BPK/Interim)'];
        $this->template->load('tmpl/dashboard', 'epermenperin/permintaan/index', $data);
    }

    public function create_form()
    {
        $data = ['title' => 'Buat Permintaan Dokumen'];
        $this->template->load('tmpl/dashboard', 'epermenperin/permintaan/form_create', $data);
    }

    public function detail($id_permintaan)
    {
        $id_permintaan  = (int)$id_permintaan;
        $row            = $this->permintaan->get_permintaan($id_permintaan);
        if (!$row) show_error('Permintaan tidak ditemukan', 404);

        $data = [
            'title' => 'Detail Permintaan',
            'row'   => $row
        ];
        $this->template->load('tmpl/dashboard', 'epermenperin/permintaan/detail', $data);
    }

    /* =========================
       DATATABLES: LIST PERMINTAAN
       ========================= */
       public function ajax_list()
       {
        $config = [
            'table' => 'trx_permintaan p',
            'select' => "
            p.id_permintaan, p.kode_permintaan, p.judul, p.tahun, p.tgl_mulai, p.tgl_deadline, p.status, p.nc_root_folder,
            (SELECT COUNT(*) FROM trx_permintaan_dokumen d WHERE d.id_permintaan=p.id_permintaan) AS total_dok,
            (SELECT COUNT(*) FROM trx_permintaan_opd o WHERE o.id_permintaan=p.id_permintaan) AS total_opd,
            (SELECT SUM(CASE WHEN x.status='TERPENUHI' THEN 1 ELSE 0 END) FROM trx_pemenuhan x WHERE x.id_permintaan=p.id_permintaan) AS done_matrix,
            (SELECT COUNT(*) FROM trx_pemenuhan x2 WHERE x2.id_permintaan=p.id_permintaan) AS total_matrix
            ",
            'column_order' => ['p.kode_permintaan','p.judul','p.tahun', 'p.tgl_mulai','p.tgl_deadline','p.status'],
            'column_search'=> ['p.kode_permintaan','p.judul','p.status','p.tahun'],
            'order'        => ['p.id_permintaan' => 'DESC'],
            'database'     => $this->db_permintaan
        ];

        $this->datatables_custom->initialize($config);
        $list = $this->datatables_custom->get_data();

        $data = [];
        $no = (int)$this->input->post('start');

        foreach ($list as $row) {
            $no++;

            $progress = 0;
            if ((int)$row->total_matrix > 0) {
                $progress = round(((int)$row->done_matrix / (int)$row->total_matrix) * 100, 2);
            }

            $badge = ($row->status === 'DRAFT')
            ? '<span class="badge badge-secondary">DRAFT</span>'
            : '<span class="badge badge-success">'.htmlspecialchars($row->status).'</span>';

            $aksi = '';

            if (cek_akses('lihat')) {
                $aksi .= '
                <a class="btn btn-sm btn-info" href="'.base_url('detail_permintaan/'.$row->id_permintaan).'">
                <i class="fa fa-eye"></i>
                </a>
                ';
            }

            $data[] = [
                'no'        => $no,
                'kode'      => '<strong>'.htmlspecialchars($row->kode_permintaan).'</strong>',
                'judul'     => htmlspecialchars($row->judul),
                'tahun'     => (int)$row->tahun,
                'tgl_mulai' => htmlspecialchars(IndonesiaTgl($row->tgl_mulai) ?? '-'),
                'dok_opd'   => (int)$row->total_dok.' dok / '.(int)$row->total_opd.' OPD',
                'deadline'  => htmlspecialchars(IndonesiaTgl($row->tgl_deadline) ?? '-'),
                'progress'  => $progress.'%',
                'status'    => $badge,
                'aksi'      => $aksi
            ];
        }

        echo json_encode([
            "draw"            => intval($this->input->post('draw')),
            "recordsTotal"    => $this->datatables_custom->count_all(),
            "recordsFiltered" => $this->datatables_custom->count_filtered(),
            "data"            => $data
        ]);
    }

    /* =========================
       API: LIST MASTER DOKUMEN (untuk ceklis di form create)
       ========================= */
       public function list_master_dokumen()
       {
        $rows = $this->db_permintaan->select('id_dokumen,no_urut,nama_dokumen,tipe_data,contoh_format_public_url,is_active', false)
        ->from('md_dokumen')
        ->where('is_active', 1)
        ->order_by('COALESCE(no_urut, id_dokumen)', 'ASC', false)
        ->get()->result_array();

        $this->_json(['status'=>true,'data'=>$rows]);
    }

    /* =========================
       API: LIST OPD (pakai id_skpd)
       ========================= */
       public function list_opd()
       {
        $rows = $this->db_permintaan->select('id_skpd,kode_opd,nama_opd,is_active', false)
        ->from('ref_opd')
        ->where('is_active', 1)
        ->order_by('nama_opd', 'ASC')
        ->get()->result_array();

        $this->_json(['status'=>true,'data'=>$rows]);
    }

    /* =========================
       API: CREATE PERMINTAAN + MATRIX + FOLDER NEXTCLOUD (Mode A)
       Payload JSON:
       {
         "judul":"....",
         "tahun":2025,
         "tgl_deadline":"2025-09-30",
         "kategori":"BPK_FINANCIAL",
         "dokumen_ids":[1,2,3],
         "skpd_ids":[1,2,3]
       }
       ========================= */
       /*public function create()
       {
        $this->db_permintaan->trans_begin();

        try {
            $payload = json_decode($this->input->raw_input_stream, true);
            if (!is_array($payload)) {
                $this->db_permintaan->trans_rollback();
                return $this->_json(['status'=>false,'message'=>'Payload JSON tidak valid'], 400);
            }

            $judul        = trim((string)($payload['judul'] ?? ''));
            $tahun        = (int)($payload['tahun'] ?? date('Y'));
            $tgl_deadline = trim((string)($payload['tgl_deadline'] ?? ''));
            $kategori     = trim((string)($payload['kategori'] ?? 'BPK'));
            $dokIds       = $payload['dokumen_ids'] ?? [];
            $skpdIds      = $payload['skpd_ids'] ?? [];

            if ($judul === '') return $this->_rollback('Judul wajib diisi', 400);
            if ($tahun < 2000) return $this->_rollback('Tahun tidak valid', 400);
            if (!is_array($dokIds) || empty($dokIds)) return $this->_rollback('Pilih minimal 1 dokumen', 400);
            if (!is_array($skpdIds) || empty($skpdIds)) return $this->_rollback('Pilih minimal 1 OPD', 400);

            $dokIds  = array_values(array_unique(array_map('intval', $dokIds)));
            $skpdIds = array_values(array_unique(array_map('intval', $skpdIds)));

            $dokumen = $this->permintaan->get_md_dokumen($dokIds);
            if (count($dokumen) !== count($dokIds)) return $this->_rollback('Ada dokumen tidak ditemukan / nonaktif', 400);

            $opd = $this->permintaan->get_ref_opd_by_skpd($skpdIds);
            if (count($opd) !== count($skpdIds)) return $this->_rollback('Ada OPD tidak ditemukan / nonaktif', 400);

            // generate kode (aman, dalam transaksi)
            $kode = $this->permintaan->gen_kode_permintaan($tahun);

            // root folder NC: BPK/{tahun}/{Judul_Slug}
            $rootName = $this->permintaan->slug_folder($judul, 70);
            $nc_root_folder = "BPK/{$tahun}/{$rootName}";

            // ensure root folder
            if (!$this->nextcloud_client->ensure_folder($nc_root_folder)) {
                return $this->_rollback('Gagal membuat root folder Nextcloud', 500);
            }

            // insert header
            $header = [
                'kode_permintaan' => $kode,
                'judul'           => $judul,
                'tahun'           => $tahun,
                'tgl_mulai'       => date('Y-m-d'),
                'tgl_deadline'    => ($tgl_deadline !== '' ? $tgl_deadline : null),
                'status'          => 'DRAFT',
                'nc_root_folder'  => $nc_root_folder,
                'created_by'      => (int)($this->session->userdata('user_id') ?? 0),
                'created_at'      => date('Y-m-d H:i:s'),
            ];
            if ($this->db_permintaan->field_exists('kategori', 'trx_permintaan')) {
                $header['kategori'] = $kategori;
            }

            $this->db_permintaan->insert('trx_permintaan', $header);
            $id_permintaan = (int)$this->db_permintaan->insert_id();

            // insert trx_permintaan_opd (pakai id_skpd)
            foreach ($opd as $o) {
                $this->db_permintaan->insert('trx_permintaan_opd', [
                    'id_permintaan' => $id_permintaan,
                    'id_skpd'       => (int)$o['id_skpd']
                ]);
            }

            // insert dokumen permintaan + folder dokumen
            $reqDocMap = [];
            $no = 1;

            foreach ($dokumen as $d) {
                $dokLabel = $this->permintaan->slug_folder($d['nama_dokumen'] ?? ('Dokumen_'.$no), 60);
                $dokCode  = 'Dok_' . str_pad((string)$no, 2, '0', STR_PAD_LEFT) . '-' . $dokLabel;

                $folder_dokumen = $nc_root_folder . '/' . $dokCode;

                $this->db_permintaan->insert('trx_permintaan_dokumen', [
                    'id_permintaan'  => $id_permintaan,
                    'id_dokumen'     => (int)$d['id_dokumen'],
                    'wajib'          => 1,
                    'deadline'       => ($tgl_deadline !== '' ? $tgl_deadline : null),
                    'catatan'        => null,
                    'folder_dokumen' => $folder_dokumen,
                ]);

                $id_req_doc = (int)$this->db_permintaan->insert_id();
                $reqDocMap[(int)$d['id_dokumen']] = $id_req_doc;

                if (!$this->nextcloud_client->ensure_folder($folder_dokumen)) {
                    return $this->_rollback('Gagal membuat folder dokumen: '.$dokCode, 500);
                }

                // kalau dokumen punya template public url, boleh kamu copy “template” ke folder (opsional nanti)
                $no++;
            }

            // matriks pemenuhan + subfolder OPD di bawah folder_dokumen
            foreach ($dokumen as $d) {
                $id_dokumen = (int)$d['id_dokumen'];
                $id_req_doc = (int)($reqDocMap[$id_dokumen] ?? 0);
                if (!$id_req_doc) continue;

                $rowReqDoc = $this->db_permintaan->select('folder_dokumen')
                ->from('trx_permintaan_dokumen')
                ->where('id_req_doc', $id_req_doc)
                ->where('id_permintaan', $id_permintaan)
                ->get()->row_array();

                $folder_dokumen = $rowReqDoc['folder_dokumen'] ?? '';
                if ($folder_dokumen === '') continue;

                foreach ($opd as $o) {
                    $kodeOpd  = trim((string)($o['kode_opd'] ?? ''));
                    $namaOpd  = trim((string)($o['nama_opd'] ?? 'OPD'));
                    $opdLabel = $this->permintaan->slug_folder(($kodeOpd ? $kodeOpd.'-' : '').$namaOpd, 60);

                    $nc_folder_target = $folder_dokumen . '/OPD_' . $opdLabel;

                    $this->db_permintaan->insert('trx_pemenuhan', [
                        'id_permintaan'     => $id_permintaan,
                        'id_req_doc'        => $id_req_doc,
                        'id_skpd'           => (int)$o['id_skpd'],
                        'status'            => 'BELUM',
                        'last_submit_at'    => null,
                        'verified_at'       => null,
                        'verified_by'       => null,
                        'catatan_verifikasi'=> null,
                        'nc_folder_target'  => $nc_folder_target,
                    ]);

                    if (!$this->nextcloud_client->ensure_folder($nc_folder_target)) {
                        return $this->_rollback('Gagal membuat subfolder OPD: '.$nc_folder_target, 500);
                    }
                }
            }

            if ($this->db_permintaan->trans_status() === false) {
                return $this->_rollback('DB transaction gagal', 500);
            }

            $this->db_permintaan->trans_commit();

            return $this->_json([
                'status' => true,
                'message'=> 'Permintaan berhasil dibuat & dikirim ke OPD.',
                'id_permintaan' => $id_permintaan,
                'kode_permintaan'=> $kode,
                'nc_root_folder' => $nc_root_folder,
                'total_dokumen'  => count($dokumen),
                'total_opd'      => count($opd),
                'total_matrix'   => count($dokumen) * count($opd),
            ]);

        } catch (Throwable $e) {
            $this->db_permintaan->trans_rollback();
            return $this->_json(['status'=>false,'message'=>$e->getMessage()], 500);
        }
    }*/

    public function create()
    {
        $this->db_permintaan->trans_begin();

        try {
            $payload = json_decode($this->input->raw_input_stream, true);
            if (!is_array($payload)) {
                $this->db_permintaan->trans_rollback();
                return $this->_json(['status'=>false,'message'=>'Payload JSON tidak valid'], 400);
            }

            $judul        = trim((string)($payload['judul'] ?? ''));
            $tahun        = (int)($payload['tahun'] ?? date('Y'));
            $tgl_deadline = trim((string)($payload['tgl_deadline'] ?? ''));
            $kategori     = trim((string)($payload['kategori'] ?? 'BPK'));
            $dokIds       = $payload['dokumen_ids'] ?? [];
            $skpdIds      = $payload['skpd_ids'] ?? [];

            if ($judul === '') return $this->_rollback('Judul wajib diisi', 400);
            if ($tahun < 2000) return $this->_rollback('Tahun tidak valid', 400);
            if (!is_array($dokIds) || empty($dokIds)) return $this->_rollback('Pilih minimal 1 dokumen', 400);
            if (!is_array($skpdIds) || empty($skpdIds)) return $this->_rollback('Pilih minimal 1 OPD', 400);

            $dokIds  = array_values(array_unique(array_map('intval', $dokIds)));
            $skpdIds = array_values(array_unique(array_map('intval', $skpdIds)));

            $dokumen = $this->permintaan->get_md_dokumen($dokIds);
            if (count($dokumen) !== count($dokIds)) return $this->_rollback('Ada dokumen tidak ditemukan / nonaktif', 400);

            $opd = $this->permintaan->get_ref_opd_by_skpd($skpdIds);
            if (count($opd) !== count($skpdIds)) return $this->_rollback('Ada OPD tidak ditemukan / nonaktif', 400);

            // generate kode (aman, dalam transaksi)
            $kode = $this->permintaan->gen_kode_permintaan($tahun);

            // root folder NC: BPK/{tahun}/{Judul_Slug}  -> hanya DISIMPAN, bukan dibuat
            $rootName = $this->permintaan->slug_folder($judul, 70);
            $nc_root_folder = "BPK/{$tahun}/{$rootName}";

            // insert header
            $header = [
                'kode_permintaan' => $kode,
                'judul'           => $judul,
                'tahun'           => $tahun,
                'tgl_mulai'       => date('Y-m-d'),
                'tgl_deadline'    => ($tgl_deadline !== '' ? $tgl_deadline : null),
                'status'          => 'DRAFT',
                'nc_root_folder'  => $nc_root_folder,
                'created_by'      => (int)($this->session->userdata('user_id') ?? 0),
                'created_at'      => date('Y-m-d H:i:s'),
            ];
            if ($this->db_permintaan->field_exists('kategori', 'trx_permintaan')) {
                $header['kategori'] = $kategori;
            }

            $this->db_permintaan->insert('trx_permintaan', $header);
            $id_permintaan = (int)$this->db_permintaan->insert_id();

            // insert trx_permintaan_opd
            foreach ($opd as $o) {
                $this->db_permintaan->insert('trx_permintaan_opd', [
                    'id_permintaan' => $id_permintaan,
                    'id_skpd'       => (int)$o['id_skpd']
                ]);
            }

            // insert trx_permintaan_dokumen (folder dokumen hanya DISIMPAN)
            $reqDocMap = [];
            $no = 1;

            foreach ($dokumen as $d) {
                $dokLabel = $this->permintaan->slug_folder($d['nama_dokumen'] ?? ('Dokumen_'.$no), 60);
                $dokCode  = 'Dok_' . str_pad((string)$no, 2, '0', STR_PAD_LEFT) . '-' . $dokLabel;
                $folder_dokumen = $nc_root_folder . '/' . $dokCode;

                $this->db_permintaan->insert('trx_permintaan_dokumen', [
                    'id_permintaan'  => $id_permintaan,
                    'id_dokumen'     => (int)$d['id_dokumen'],
                    'wajib'          => 1,
                    'deadline'       => ($tgl_deadline !== '' ? $tgl_deadline : null),
                    'catatan'        => null,
                    'folder_dokumen' => $folder_dokumen,
                ]);

                $id_req_doc = (int)$this->db_permintaan->insert_id();
                $reqDocMap[(int)$d['id_dokumen']] = $id_req_doc;

                $no++;
            }

            // matriks pemenuhan (nc_folder_target hanya DISIMPAN)
            foreach ($dokumen as $d) {
                $id_dokumen = (int)$d['id_dokumen'];
                $id_req_doc = (int)($reqDocMap[$id_dokumen] ?? 0);
                if (!$id_req_doc) continue;

                $rowReqDoc = $this->db_permintaan->select('folder_dokumen')
                    ->from('trx_permintaan_dokumen')
                    ->where('id_req_doc', $id_req_doc)
                    ->where('id_permintaan', $id_permintaan)
                    ->get()->row_array();

                $folder_dokumen = $rowReqDoc['folder_dokumen'] ?? '';
                if ($folder_dokumen === '') continue;

                foreach ($opd as $o) {
                    $kodeOpd  = trim((string)($o['kode_opd'] ?? ''));
                    $namaOpd  = trim((string)($o['nama_opd'] ?? 'OPD'));
                    $opdLabel = $this->permintaan->slug_folder(($kodeOpd ? $kodeOpd.'-' : '').$namaOpd, 60);

                    $nc_folder_target = $folder_dokumen . '/OPD_' . $opdLabel;

                    $this->db_permintaan->insert('trx_pemenuhan', [
                        'id_permintaan'      => $id_permintaan,
                        'id_req_doc'         => $id_req_doc,
                        'id_skpd'            => (int)$o['id_skpd'],
                        'status'             => 'BELUM',
                        'last_submit_at'     => null,
                        'verified_at'        => null,
                        'verified_by'        => null,
                        'catatan_verifikasi' => null,
                        'nc_folder_target'   => $nc_folder_target,
                    ]);
                }
            }

            if ($this->db_permintaan->trans_status() === false) {
                return $this->_rollback('DB transaction gagal', 500);
            }

            $this->db_permintaan->trans_commit();

            return $this->_json([
                'status' => true,
                'message'=> 'Permintaan berhasil dibuat. Folder Nextcloud akan dibuat saat OPD upload.',
                'id_permintaan' => $id_permintaan,
                'kode_permintaan'=> $kode,
                'nc_root_folder' => $nc_root_folder,
                'total_dokumen'  => count($dokumen),
                'total_opd'      => count($opd),
                'total_matrix'   => count($dokumen) * count($opd),
            ]);

        } catch (Throwable $e) {
            $this->db_permintaan->trans_rollback();
            return $this->_json(['status'=>false,'message'=>$e->getMessage()], 500);
        }
    }

    /* =========================
       DETAIL: Progress per dokumen (BPK view)
       ========================= */
       public function dashboard_dokumen($id_permintaan)
       {
        $id_permintaan = (int)$id_permintaan;
        $rows = $this->permintaan->dashboard_per_dokumen($id_permintaan);
        $this->_json(['status'=>true,'data'=>$rows]);
    }

    /* =========================
       DETAIL: Progress per OPD (ringkas)
       ========================= */
       public function dashboard_opd($id_permintaan)
       {
        $id_permintaan = (int)$id_permintaan;
        $rows = $this->permintaan->dashboard_per_opd($id_permintaan);
        $this->_json(['status'=>true,'data'=>$rows]);
    }

    /* =========================
       Helpers JSON
       ========================= */
       private function _json($arr, $code = 200)
       {
        return $this->output
        ->set_status_header($code)
        ->set_content_type('application/json', 'utf-8')
        ->set_output(json_encode($arr));
    }

    private function _rollback($msg, $code = 400)
    {
        $this->db_permintaan->trans_rollback();
        return $this->_json(['status'=>false,'message'=>$msg], $code);
    }
}
