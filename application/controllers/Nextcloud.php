<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Nextcloud extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        // jangan panggil Nextcloud API di constructor
    }

    private function json($arr, $code = 200)
    {
        return $this->output
        ->set_status_header($code)
        ->set_content_type('application/json', 'utf-8')
        ->set_output(json_encode($arr));
    }

    /**
     * Getter instance Nextcloud_client (stabil untuk MY_Controller + MX)
     */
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
        $data   = [
            'title' => "Storage Nextcloud"
        ];
        
        $this->template->load('tmpl/layout', 'nextcloud/data', $data);
    }

    // POST JSON {folder_name:"2026/DINAS"}
    public function create_folder()
    {
        try {
            $data   = json_decode($this->input->raw_input_stream, true);
            $folder = trim($data['folder_name'] ?? '');

            if ($folder === '') {
                return $this->json(['status'=>'error','message'=>'Nama folder kosong'], 400);
            }

            $ok = $this->NC()->ensure_folder($folder);

            return $this->json(
                $ok
                ? ['status'=>'success','message'=>'Folder siap digunakan: '.$folder]
                : ['status'=>'error','message'=>'Gagal membuat folder'],
                $ok ? 200 : 500
            );
        } catch (Throwable $e) {
            return $this->json(['status'=>'error','message'=>$e->getMessage()], 500);
        }
    }

    // POST JSON: { parent:"TPP", name:"SUB_BARU" }
    // POST JSON: { parent:"TPP", name:"SUB_BARU" } atau { parent:"TPP", subfolder:"SUB_BARU" }
    public function create_subfolder()
    {
        try {
            $data   = json_decode($this->input->raw_input_stream, true);

            $parent = $this->nc_clean_path($data['parent'] ?? '');
            // terima 2 versi key biar backward-compatible
            $name   = $this->nc_clean_segment($data['name'] ?? ($data['subfolder'] ?? ''));

            if ($name === '') {
                return $this->json(['status'=>'error','message'=>'Nama subfolder kosong'], 400);
            }

            // parent boleh kosong (ROOT), tapi kalau kamu mau *wajib bukan ROOT*, enforce di JS aja
            $full = $parent ? ($parent.'/'.$name) : $name;

            $ok = $this->NC()->ensure_folder($full);

            return $this->json(
                $ok
                ? ['status'=>'success','message'=>'Subfolder dibuat: '.$full, 'path'=>$full]
                : ['status'=>'error','message'=>'Gagal membuat subfolder'],
                $ok ? 200 : 500
            );

        } catch (Throwable $e) {
            return $this->json(['status'=>'error','message'=>$e->getMessage()], 500);
        }
    }

    /**
     * Normalisasi path folder: hilangkan slash ganda, backslash, ../, dll.
     * output contoh: "TPP/Sub"
     */
    private function nc_clean_path($path)
    {
        $path = trim((string)$path);
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#/+#', '/', $path);
        $path = trim($path, "/ \t\n\r\0\x0B");

        // blok traversal
        if (strpos($path, '..') !== false) {
            return '';
        }
        return $path;
    }

    /**
     * Normalisasi nama folder 1 segmen (tanpa slash)
     */
    private function nc_clean_segment($seg)
    {
        $seg = trim((string)$seg);
        $seg = str_replace(['\\','/'], ' ', $seg);
        $seg = preg_replace('/\s+/', ' ', $seg);
        $seg = trim($seg);

        if ($seg === '' || strpos($seg, '..') !== false) return '';
        return $seg;
    }


    // GET /nextcloud/list_folders_depth1
    public function list_folders_depth1()
    {
        try {
            $res = $this->NC()->list_folders_depth1();

            if (!$res['ok']) {
                return $this->json([
                    'status'   => 'error',
                    'message'  => $res['error'] ?? 'Gagal load folder',
                    'debug_url'=> $res['debug_url'] ?? null
                ], 500);
            }

            $folders = $res['folders'] ?? [];
            return $this->json([
                'status'  => 'success',
                'folders' => $folders,
                'count'   => count($folders)
            ]);
        } catch (Throwable $e) {
            return $this->json(['status'=>'error','message'=>$e->getMessage()], 500);
        }
    }

    // alias (kalau ada kode lama)
    public function get_folders()
    {
        return $this->list_folders_depth1();
    }

    public function list_files()
    {
        try {
            $folder = trim($this->input->get('folder', true) ?? '');
            $debug  = (int)($this->input->get('debug', true) ?? 0);

            $res = $this->NC()->list_files($folder);

            if (!$res['ok']) {
                return $this->json([
                    'status'=>'error',
                    'message'=>$res['error'] ?? 'Gagal list file',
                    'debug_url'=>$res['debug_url'] ?? null
                ], 500);
            }

            // kalau debug=1, tampilkan potongan XML biar kita lihat isi PROPFIND
            if ($debug === 1) {
                return $this->json([
                    'status'     => 'success',
                    'folder'     => $folder,
                    'debug_url'  => $res['debug_url'] ?? null,
                    'items'      => $res['items'] ?? [],
                    'xml_head'   => substr($res['raw_xml'] ?? '', 0, 600),
                    'xml_tail'   => substr($res['raw_xml'] ?? '', -600),
                ]);
            }

            return $this->json([
                'status'=>'success',
                'items' => $res['items'] ?? []
            ]);
        } catch (Throwable $e) {
            return $this->json(['status'=>'error','message'=>$e->getMessage()], 500);
        }
    }

    // GET /nextcloud/view?folder=TPP&name=file.pdf
    public function view()
    {
        try {
            $folder = trim($this->input->get('folder', true) ?? '');
            $name   = trim($this->input->get('name', true) ?? '');

            if ($name === '') show_error('Nama file kosong', 400);

            $remote = $folder ? (trim($folder,'/').'/'.$name) : $name;

            $res = $this->NC()->stream($remote);
            if (!$res['ok']) show_error('Gagal membuka file', 500);

            header('Content-Type: '.$res['content_type']);
            header('Content-Disposition: inline; filename="'.basename($name).'"');
            echo $res['body'];
            exit;
        } catch (Throwable $e) {
            show_error($e->getMessage(), 500);
        }
    }

    //GET Public_URL
    public function view_public()
    {
        $folder = trim($this->input->get('folder', true) ?? '');
        $name   = trim($this->input->get('name', true) ?? '');
        if ($name === '') show_error('Nama file kosong', 400);

        $remote = $folder ? (trim($folder,'/').'/'.$name) : $name;

        $res = $this->NC()->get_public_url($remote);
        if (!$res['ok']) show_error('Gagal buat public link: '.($res['error'] ?? '-'), 500);

        redirect($res['url']);
    }


    // POST JSON: { folder:"TPP/Sub", name:"file.pdf" }
    public function delete_file()
    {
        try {
            $data   = json_decode($this->input->raw_input_stream, true);
            $folder = trim($data['folder'] ?? '');
            $name   = trim($data['name'] ?? '');

            if ($name === '') {
                return $this->json(['status'=>'error','message'=>'Nama file kosong'], 400);
            }

            $remote = $folder ? (trim($folder,'/').'/'.$name) : $name;

            $res = $this->NC()->delete($remote);
            if (!$res['ok']) {
                return $this->json(['status'=>'error','message'=>$res['error'] ?? 'Gagal hapus'], 500);
            }

        // refresh list folder aktif
            $list = $this->NC()->list_files($folder);

            return $this->json([
                'status'=>'success',
                'message'=>'File dihapus',
                'items'=> $list['ok'] ? ($list['items'] ?? []) : []
            ]);
        } catch (Throwable $e) {
            return $this->json(['status'=>'error','message'=>$e->getMessage()], 500);
        }
    }


    // POST multipart: folder + file (single Upload)
   /* public function upload_to_folder()
    {
        try {
            $folder = trim($this->input->post('folder', true) ?? '');

            $config['upload_path']   = './dist/assets/tmp_upload/';
            $config['allowed_types'] = 'pdf|jpg|jpeg|png';
            $config['max_size']      = 10240;

            if (!is_dir($config['upload_path'])) {
                @mkdir($config['upload_path'], 0775, true);
            }

            $this->load->library('upload', $config);

            if (!$this->upload->do_upload('file')) {
                return $this->json(['status'=>'error','message'=>$this->upload->display_errors('','')], 400);
            }

            $fileData  = $this->upload->data();
            $localPath = $fileData['full_path'];
            $fileName  = $fileData['file_name'];

            $up = $this->NC()->upload($folder, $fileName, $localPath);
            @unlink($localPath);

            if (!$up['ok']) {
                return $this->json(['status'=>'error','message'=>$up['error'] ?? 'Upload gagal'], 500);
            }

            // refresh isi folder aktif
            $list = $this->NC()->list_files($folder);

            return $this->json([
                'status'  =>'success',
                'message' =>'Upload berhasil',
                'remote'  => $up['remote'] ?? '',
                'items'   => $list['ok'] ? ($list['items'] ?? []) : []
            ]);
        } catch (Throwable $e) {
            return $this->json(['status'=>'error','message'=>$e->getMessage()], 500);
        }
    }*/

    // POST multipart: folder + file (Multiple Upload)
    public function upload_to_folder()
    {
        try {
            $folder = trim($this->input->post('folder', true) ?? '');

            $tmpDir = './dist/assets/tmp_upload/';
            if (!is_dir($tmpDir)) @mkdir($tmpDir, 0775, true);

            if (empty($_FILES['files']['name'])) {
                return $this->json(['status'=>'error','message'=>'Tidak ada file yang dipilih'], 400);
            }

            $allowed = ['pdf','jpg','jpeg','png','doc','docx','xls','xlsx']; // sesuaikan
            $maxSize = 10240; // KB (10MB)

            $success = [];
            $failed  = [];

            $filesCount = is_array($_FILES['files']['name']) ? count($_FILES['files']['name']) : 0;

            for ($i=0; $i<$filesCount; $i++) {

                // skip kalau empty
                if (!$_FILES['files']['name'][$i]) continue;

                $name = $_FILES['files']['name'][$i];
                $size = (int)$_FILES['files']['size'][$i];
                $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));

                // validasi ekstensi
                if (!in_array($ext, $allowed, true)) {
                    $failed[] = ['file'=>$name,'error'=>'Tipe file tidak diizinkan'];
                    continue;
                }

                // validasi ukuran
                if ($size > ($maxSize * 1024)) {
                    $failed[] = ['file'=>$name,'error'=>'Ukuran melebihi limit '.($maxSize/1024).'MB'];
                    continue;
                }

                // pindahkan ke tmp
                $safeName = preg_replace('/[^\w\.\-\(\)\s]+/u', '_', $name);
                $localPath = $tmpDir . time().'_'.$i.'_'.$safeName;

                if (!move_uploaded_file($_FILES['files']['tmp_name'][$i], $localPath)) {
                    $failed[] = ['file'=>$name,'error'=>'Gagal simpan file sementara'];
                    continue;
                }

                // upload ke nextcloud
                $up = $this->NC()->upload($folder, $safeName, $localPath);
                @unlink($localPath);

                if (!empty($up['ok'])) {
                    $success[] = ['file'=>$name,'remote'=>$up['remote'] ?? ''];
                } else {
                    $failed[] = ['file'=>$name,'error'=>$up['error'] ?? 'Upload gagal'];
                }
            }

            // refresh list folder yang sedang dibuka
            $list = $this->NC()->list_files($folder);

            return $this->json([
                'status'  => 'success',
                'message' => 'Upload selesai. Berhasil: '.count($success).', Gagal: '.count($failed),
                'success' => $success,
                'failed'  => $failed,
                'items'   => $list['ok'] ? ($list['items'] ?? []) : []
            ]);

        } catch (Throwable $e) {
            return $this->json(['status'=>'error','message'=>$e->getMessage()], 500);
        }
    }


    public function delete($remotePath) 
    {
            // remotePath: contoh "TPP/file.pdf" atau "TPP/Sub/file.pdf"
        $remotePath = trim(str_replace('\\','/',$remotePath), '/');
        if ($remotePath === '') return ['ok'=>false,'error'=>'Remote path kosong'];

        $url = $this->build_url($remotePath, false);
        $res = $this->curl_exec($url, 'DELETE', [], null, 60);

            // 204 No Content umumnya sukses, kadang 200
        if (!in_array($res['http'], [200,204], true)) {
            return ['ok'=>false,'http'=>$res['http'],'error'=>'DELETE gagal','debug_url'=>$url];
        }
        return ['ok'=>true,'http'=>$res['http']];
    }

    public function stream($remotePath) 
    {
            // return content untuk proxy view
        $remotePath = trim(str_replace('\\','/',$remotePath), '/');
        if ($remotePath === '') return ['ok'=>false,'error'=>'Remote path kosong'];

        $url = $this->build_url($remotePath, false);
        $res = $this->curl_exec($url, 'GET', [], null, 120);

        if ($res['http'] != 200) {
            return ['ok'=>false,'http'=>$res['http'],'error'=>'GET gagal','debug_url'=>$url];
        }

            // ambil content-type dari header response
        $ctype = 'application/octet-stream';
        if (preg_match('/Content-Type:\s*([^\r\n]+)/i', $res['headers'], $m)) {
            $ctype = trim($m[1]);
        }

        return ['ok'=>true,'content_type'=>$ctype,'body'=>$res['body']];
    }

}
