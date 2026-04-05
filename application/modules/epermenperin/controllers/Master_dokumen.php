<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Master_dokumen extends MY_Controller
{
    /** @var CI_DB_query_builder */
    protected $db_ep;

    /** @var string */
    protected $nc_template_root = 'TEMPLATE_BPK/MASTER_DOKUMEN';

    public function __construct()
    {
        parent::__construct();

        cek_login(); // aktifkan kalau sudah final

        $this->load->model('Db_config_model');
        $this->load->model('epermenperin/Master_dokumen_model', 'mdok');

        // koneksi DB dinamis modul epermenperin
        $db_config = $this->Db_config_model->get_db_config('epermenperin');
        if (!$db_config) show_error('Konfigurasi DB e-Permenperin tidak ditemukan.');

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
        $this->mdok->set_db($this->db_ep);

        $this->load->library('Datatables_custom');
        $this->load->library('Nextcloud_client');
    }

    private function json($arr, $code = 200)
    {
        return $this->output
        ->set_status_header($code)
        ->set_content_type('application/json', 'utf-8')
        ->set_output(json_encode($arr));
    }

    private function NC()
    {
        // Nextcloud_client sudah diload, normal CI3
        if (isset($this->nextcloud_client) && is_object($this->nextcloud_client)) {
            return $this->nextcloud_client;
        }
        // fallback
        if (class_exists('Nextcloud_client')) return new Nextcloud_client();
        throw new Exception('Nextcloud_client gagal diinisialisasi.');
    }

    public function index()
    {
        $data = [
            'title' => 'Master Dokumen (BPK/Interim)',
            'tipe_data' => ['PDF','EXCEL','EXCEL+PDF','WORD','WORD+PDF','LAINNYA'],
            'template_root' => $this->nc_template_root,
        ];

        $this->template->load('tmpl/dashboard', 'epermenperin/master_dokumen/index', $data);
    }

    public function ajax_list()
    {
        $config = [
            'table'  => 'md_dokumen d',
            'select' => 'd.id_dokumen, d.no_urut, d.nama_dokumen, d.tipe_data, d.jenis_ppk,
            d.contoh_format_type, d.contoh_format_url, d.contoh_format_public_url, d.is_active',
            'column_order'  => ['d.no_urut','d.nama_dokumen','d.tipe_data','d.jenis_ppk','d.is_active', null],
            'column_search' => ['d.no_urut','d.nama_dokumen','d.tipe_data','d.jenis_ppk'],
            'order' => ['d.no_urut' => 'ASC'],
            'database' => $this->db_ep
        ];

        $this->datatables_custom->initialize($config);
        $list = $this->datatables_custom->get_data();

        $data = [];
        $no = (int)$_POST['start'];

        foreach ($list as $row) {
            $no++;

            $status = ((int)$row->is_active === 1)
            ? '<span class="badge badge-success">Aktif</span>'
            : '<span class="badge badge-secondary">Nonaktif</span>';

            $tplBadge = '<span class="badge badge-light">-</span>';
            if ($row->contoh_format_type === 'URL' && !empty($row->contoh_format_url)) {
                $tplBadge = '<span class="badge badge-info">URL</span>';
            }
            if ($row->contoh_format_type === 'UPLOAD' && !empty($row->contoh_format_public_url)) {
                $tplBadge = '<span class="badge badge-primary">UPLOAD</span>';
            }

            $btnView = '';
            if ($row->contoh_format_type === 'URL' && !empty($row->contoh_format_url)) {
                $btnView = '<a class="btn btn-sm btn-secondary" target="_blank" href="'.htmlspecialchars($row->contoh_format_url).'">
                <i class="fa fa-eye"></i>
                </a>';
            } elseif ($row->contoh_format_type === 'UPLOAD' && !empty($row->contoh_format_public_url)) {
                $btnView = '<a class="btn btn-sm btn-secondary" target="_blank" href="'.htmlspecialchars($row->contoh_format_public_url).'">
                <i class="fa fa-eye"></i>
                </a>';
            } else {
                $btnView = '<button class="btn btn-sm btn-secondary" disabled><i class="fa fa-eye"></i></button>';
            }

            $aksi = '';
            if (cek_akses('edit')) {
                $aksi = '
            <button class="btn btn-sm btn-info btn-edit" data-id="'.$row->id_dokumen.'"><i class="fa fa-edit"></i></button>
            <button class="btn btn-sm btn-warning btn-upload" data-id="'.$row->id_dokumen.'"><i class="fa fa-upload"></i></button>
            '.$btnView.'
            <button class="btn btn-sm btn-danger btn-hapus" data-id="'.$row->id_dokumen.'"><i class="fa fa-trash"></i></button>
            ';
            }
            

            $data[] = [
                $no,
                (int)$row->no_urut,
                htmlspecialchars($row->nama_dokumen),
                '<span class="badge badge-light">'.htmlspecialchars($row->tipe_data).'</span>',
                htmlspecialchars((string)$row->jenis_ppk),
                $tplBadge,
                $status,
                $aksi
            ];
        }

        echo json_encode([
            "draw"            => intval($this->input->post('draw')),
            "recordsTotal"    => $this->datatables_custom->count_all(),
            "recordsFiltered" => $this->datatables_custom->count_filtered(),
            "data"            => $data
        ]);
    }

    public function get($id)
    {
        $id = (int)$id;
        $row = $this->mdok->get_by_id($id);
        if (!$row) return $this->json(['status'=>false,'message'=>'Data tidak ditemukan'], 404);
        return $this->json(['status'=>true,'data'=>$row]);
    }

    public function simpan()
    {
        $in = $this->input->post(NULL, true);

        $id   = (int)($in['id_dokumen'] ?? 0);
        $noUr = (int)($in['no_urut'] ?? 0);
        $nama = trim((string)($in['nama_dokumen'] ?? ''));
        $tipe = trim((string)($in['tipe_data'] ?? 'PDF'));
        $ppk  = trim((string)($in['jenis_ppk'] ?? ''));
        $type = trim((string)($in['contoh_format_type'] ?? 'URL')); // URL/UPLOAD
        $url  = trim((string)($in['contoh_format_url'] ?? ''));
        $active = (int)($in['is_active'] ?? 1);

        if ($nama === '') return $this->json(['status'=>false,'message'=>'Nama dokumen wajib diisi'], 400);
        if (!in_array($type, ['URL','UPLOAD'], true)) $type = 'URL';

        $data = [
            'no_urut' => $noUr,
            'nama_dokumen' => $nama,
            'tipe_data' => $tipe,
            'jenis_ppk' => $ppk,
            'contoh_format_type' => $type,
            'contoh_format_url' => ($type === 'URL' ? $url : null),
            'is_active' => $active,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($id > 0) {
            $ok = $this->mdok->update($id, $data);
            return $this->json([
                'status' => (bool)$ok,
                'message'=> $ok ? 'Dokumen berhasil diperbarui' : 'Gagal memperbarui data'
            ]);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $newId = $this->mdok->insert($data);

        return $this->json([
            'status' => (bool)$newId,
            'message'=> $newId ? 'Dokumen berhasil ditambahkan' : 'Gagal menambahkan data'
        ]);
    }

    public function hapus($id)
    {
        $id = (int)$id;
        $row = $this->mdok->get_by_id($id);
        if (!$row) return $this->json(['status'=>false,'message'=>'Data tidak ditemukan'], 404);

        $ok = $this->mdok->update($id, [
            'is_active' => 0,
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return $this->json([
            'status' => (bool)$ok,
            'message'=> $ok ? 'Dokumen dinonaktifkan' : 'Gagal menonaktifkan dokumen'
        ]);
    }

    /**
     * Upload template ke Nextcloud (OPSI A)
     * - remote selalu sama: TEMPLATE_BPK/MASTER_DOKUMEN/md_{id}.{ext}
     * - overwrite aman
     * - public_url disimpan
     */
    public function upload_template()
    {
        try {
            $id = (int)$this->input->post('id_dokumen', true);
            if ($id <= 0) return $this->json(['status'=>false,'message'=>'ID dokumen tidak valid'], 400);

            $row = $this->mdok->get_by_id($id);
            if (!$row) return $this->json(['status'=>false,'message'=>'Data tidak ditemukan'], 404);

            if (empty($_FILES['file']['name'])) {
                return $this->json(['status'=>false,'message'=>'File template belum dipilih'], 400);
            }

            $allowed = $this->allowed_ext_by_tipe($row['tipe_data']);
            $ext = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed, true)) {
                return $this->json([
                    'status'=>false,
                    'message'=>'Tipe file tidak diizinkan. Allowed: '.implode(', ', $allowed)
                ], 400);
            }

            // pastikan folder template ada
            if (!$this->NC()->ensure_folder($this->nc_template_root)) {
                return $this->json(['status'=>false,'message'=>'Gagal menyiapkan folder template Nextcloud'], 500);
            }

            // simpan sementara
            $tmpDir = './dist/assets/tmp_upload/';
            if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);

            $local = $tmpDir . 'md_'.$id.'_'.time().'.'.$ext;
            if (!move_uploaded_file($_FILES['file']['tmp_name'], $local)) {
                return $this->json(['status'=>false,'message'=>'Gagal menyimpan file sementara'], 500);
            }

            // OPSI A: nama file remote tetap
            $remoteFile = 'md_'.$id.'.'.$ext;
            $up = $this->NC()->upload($this->nc_template_root, $remoteFile, $local);
            @unlink($local);

            if (empty($up['ok'])) {
                return $this->json(['status'=>false,'message'=>$up['error'] ?? 'Upload Nextcloud gagal'], 500);
            }

            $ncPath = $this->nc_template_root.'/'.$remoteFile;

            // generate public url (boleh refresh tiap upload supaya pasti valid)
            $pub = $this->NC()->get_public_url($ncPath);
            if (empty($pub['ok'])) {
                return $this->json(['status'=>false,'message'=>'Upload OK tapi gagal bikin public link: '.($pub['error'] ?? '-')], 500);
            }

            $ok = $this->mdok->update($id, [
                'contoh_format_type' => 'UPLOAD',
                'contoh_format_nc_path' => $ncPath,
                'contoh_format_public_url' => $pub['url'],
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            return $this->json([
                'status' => (bool)$ok,
                'message'=> $ok ? 'Template berhasil diupload & public link disimpan' : 'Upload OK tapi gagal update DB',
                'public_url' => $pub['url'],
                'nc_path' => $ncPath
            ]);

        } catch (Throwable $e) {
            return $this->json(['status'=>false,'message'=>$e->getMessage()], 500);
        }
    }

    private function allowed_ext_by_tipe($tipe)
    {
        $tipe = strtoupper((string)$tipe);

        switch ($tipe) {
            case 'PDF': return ['pdf'];
            case 'EXCEL': return ['xls','xlsx'];
            case 'WORD': return ['doc','docx'];
            case 'EXCEL+PDF': return ['xls','xlsx','pdf'];
            case 'WORD+PDF': return ['doc','docx','pdf'];
            default:
                // LAINNYA (tetap dibatasi biar aman)
            return ['pdf','xls','xlsx','doc','docx','zip','rar'];
        }
    }
}
