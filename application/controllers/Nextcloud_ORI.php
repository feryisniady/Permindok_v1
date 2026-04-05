<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Nextcloud extends MY_Controller 
{

	public function __construct() {
		parent::__construct();

		$this->load->model('Admin_model', 'admin');
		$this->load->model('Role_model', 'role');
		$this->load->model('Menu_model', 'menu');
		$this->load->model('lhkpn/Konfigurasi_model', 'konfigurasi');
		$this->load->model('Db_config_model');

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
		$this->db_starter = $this->load->database($db_conn, TRUE);
		$this->admin->set_db($this->db_starter);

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

    public function index()
    {
    	$this->template->load('tmpl/layout', 'nextcloud/data');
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

    /*END FUNGSI NEXTCLOUD*/
}
