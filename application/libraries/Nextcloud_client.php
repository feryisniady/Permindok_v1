<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Nextcloud_client {

    protected $ci;
    protected $base;   // .../remote.php/dav/files/
    protected $user;   // fery
    protected $pass;
    protected $root;   // LHKPN

    public function __construct() 
    {
        $this->ci =& get_instance();

        // ambil dari config yang sudah ada (sesuai kode kamu yang jalan)
        $this->base = rtrim($this->ci->config->item('nextcloud_url'), '/') . '/';
        $this->user = trim((string)$this->ci->config->item('nextcloud_username'));
        $this->pass = (string)$this->ci->config->item('nextcloud_password');
        $this->root = trim((string)$this->ci->config->item('nextcloud_folder'), '/'); // LHKPN

        if ($this->base === '/' || $this->user === '' || $this->pass === '') {
            // jangan throw biar gak bikin blank page
            log_message('error', 'Nextcloud config incomplete. Check application/config/nextcloud.php');
        }
    }

    /* ======================
     * Util
     * ====================== */

    private function is_retryable_http($http)
    {
        // 423 Locked (Nextcloud sering), 429 too many requests, 5xx server error
        return in_array((int)$http, [423, 429, 500, 502, 503, 504], true);
    }

    private function sleep_backoff($attempt)
    {
        // 1: 200ms, 2: 500ms, 3: 900ms
        $ms = [200, 500, 900];
        $idx = max(0, min(count($ms)-1, (int)$attempt-1));
        usleep($ms[$idx] * 1000);
    }

    private function encode_path($path) 
    {
        $path = trim((string)$path);
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#/+#','/',$path);
        $path = trim($path, '/');
        if ($path === '') return '';
        $parts = explode('/', $path);
        $parts = array_map('rawurlencode', $parts);
        return implode('/', $parts);
    }

    private function build_url($relativePath = '', $isFolder = true) 
    {
        // final: base/{user}/{root}/{relativePath}
        $full = rawurlencode($this->user) . '/';
        if ($this->root !== '') $full .= $this->encode_path($this->root) . '/';
        if ($relativePath !== '') $full .= $this->encode_path($relativePath);

        $url = $this->base . $full;
        if ($isFolder) $url .= '/';
        return $url;
    }

    private function curl_exec($url, $method = 'GET', $headers = [], $body = null, $timeout = 60) 
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_USERPWD        => $this->user . ':' . $this->pass,
            CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_HTTPHEADER     => array_merge([
                'User-Agent: CI3-Nextcloud',
                'OCS-APIREQUEST: true',
            ], $headers),
            CURLOPT_SSL_VERIFYPEER => false, // dev
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);

        if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, $body);

        $raw = curl_exec($ch);
        $err = curl_error($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $hdrSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        if ($raw === false) return ['ok'=>false,'http'=>0,'err'=>$err,'headers'=>'','body'=>''];
        return [
            'ok' => ($http >= 200 && $http < 300),
            'http'=>$http,
            'err'=>$err,
            'headers'=>substr($raw,0,$hdrSize),
            'body'=>substr($raw,$hdrSize)
        ];
    }

    /*public function ensure_folder($folderPath) 
    {
        // folderPath contoh: "2026/DINAS PENDIDIKAN"
        $folderPath = trim(str_replace('\\','/',$folderPath), '/');
        if ($folderPath === '') return true;

        $parts = explode('/', $folderPath);
        $current = '';

        foreach ($parts as $seg) {
            $seg = trim($seg);
            if ($seg === '') continue;

            $current = ($current === '') ? $seg : ($current.'/'.$seg);

            // cek exist pakai PROPFIND depth:0
            $url = $this->build_url($current, true);
            $res = $this->curl_exec($url, 'PROPFIND', ['Depth: 0']);

            if ($res['http'] == 404) {
                $mk = $this->curl_exec($url, 'MKCOL');
                if (!in_array($mk['http'], [201,204,405,409], true)) return false;
            } elseif ($res['http'] != 207) {
                // selain 207/404 kita anggap gagal
                return false;
            }
        }

        return true;
    }*/

    public function ensure_folder($folderPath)
    {
        $folderPath = trim(str_replace('\\','/',$folderPath), '/');
        if ($folderPath === '') return true;

        $parts = array_values(array_filter(explode('/', $folderPath), function($v){
            return trim($v) !== '';
        }));

        $current = '';

        foreach ($parts as $seg) {
            $seg = trim($seg);
            if ($seg === '') continue;

            $current = ($current === '') ? $seg : ($current.'/'.$seg);
            $url = $this->build_url($current, true);

            // Strategi: Coba MKCOL langsung (lebih hemat daripada PROPFIND)
            // Kalau sudah ada: Nextcloud biasanya balas 405 (Method Not Allowed) -> anggap OK.
            $ok = false;
            $last = null;

            for ($attempt=1; $attempt<=3; $attempt++) {
                $mk = $this->curl_exec($url, 'MKCOL', [], null, 30);
                $last = $mk;

                if (in_array((int)$mk['http'], [201, 204, 405], true)) {
                    $ok = true;
                    break;
                }

                // 409 bisa terjadi kalau parent dianggap belum siap/lag (rare),
                // atau ada kondisi lain. Kita cek PROPFIND depth 0 sebagai verifikasi.
                if ((int)$mk['http'] === 409) {
                    $pf = $this->curl_exec($url, 'PROPFIND', ['Depth: 0'], null, 30);
                    if ((int)$pf['http'] === 207) {
                        $ok = true;
                        break;
                    }
                }

                // retry untuk locked / overload / 5xx
                if ($this->is_retryable_http($mk['http'])) {
                    $this->sleep_backoff($attempt);
                    continue;
                }

                // selain itu -> gagal permanen
                break;
            }

            if (!$ok) {
                log_message('error', 'NC ensure_folder failed: path='.$current.' http='.(int)($last['http'] ?? 0).' err='.(string)($last['err'] ?? ''));
                return false;
            }
        }

        return true;
    }

    public function list_folders_depth1() 
    {
        // list folder di root LHKPN depth 1
        $url = $this->build_url('', true);

        $res = $this->curl_exec($url, 'PROPFIND', ['Depth: 1','Accept: application/xml']);
        if ($res['http'] != 207) {
            return ['ok'=>false,'folders'=>[], 'error'=>'PROPFIND gagal HTTP '.$res['http'], 'debug_url'=>$url];
        }

        return ['ok'=>true, 'folders'=>$this->parse_folders($res['body']), 'debug_url'=>$url];
    }

    private function parse_folders($xmlStr) 
    {
        $xmlStr = ltrim((string)$xmlStr);
        libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0','UTF-8');
        $ok = $dom->loadXML($xmlStr, LIBXML_NONET | LIBXML_PARSEHUGE);
        if (!$ok) return [];

        $xp = new DOMXPath($dom);
        $xp->registerNamespace('d', 'DAV:');

        $responses = $xp->query('//d:response');
        $folders = [];

        foreach ($responses as $resp) {
            $hrefNode = $xp->query('./d:href', $resp)->item(0);
            if (!$hrefNode) continue;

            $href = $hrefNode->nodeValue;
            $name = urldecode(basename(trim($href, '/')));
            if ($name === '' || strtoupper($name) === strtoupper($this->root)) continue;

            $isCollection = $xp->query('.//d:resourcetype/d:collection', $resp);
            if ($isCollection && $isCollection->length > 0) $folders[] = $name;
        }

        return array_values(array_unique($folders));
    }

    public function list_files($folder = '') 
    {
        $folder = trim(str_replace('\\','/',$folder), '/');
        $url = $this->build_url($folder, true);

        $res = $this->curl_exec($url, 'PROPFIND', ['Depth: 1','Accept: application/xml']);
        if ($res['http'] != 207) {
            return ['ok'=>false,'items'=>[], 'error'=>'PROPFIND gagal HTTP '.$res['http'], 'debug_url'=>$url];
        }

        return [
            'ok'=>true,
            'items'=>$this->parse_items($res['body']),
            'debug_url'=>$url,
            'raw_xml'=>$res['body'], // <--- penting buat debug
        ];
    }

    private function parse_items($xmlStr) 
    {
        $xmlStr = ltrim((string)$xmlStr);
        libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0','UTF-8');
        $ok = $dom->loadXML($xmlStr, LIBXML_NONET | LIBXML_PARSEHUGE);
        if (!$ok) return [];

        $xp = new DOMXPath($dom);
        $xp->registerNamespace('d', 'DAV:');

        $responses = $xp->query('//d:response');
        if (!$responses || $responses->length === 0) return [];

        // href pertama = folder itu sendiri
        $firstHref = '';
        $h0 = $xp->query('./d:href', $responses->item(0))->item(0);
        if ($h0) $firstHref = rtrim($h0->nodeValue, '/');

        $items = [];

        foreach ($responses as $resp) {
            $hrefNode = $xp->query('./d:href', $resp)->item(0);
            $href = $hrefNode ? rtrim($hrefNode->nodeValue, '/') : '';

            // skip folder itu sendiri
            if ($firstHref !== '' && $href === $firstHref) continue;

            // displayname kadang kosong di Nextcloud -> fallback ke basename(href)
            $nameNode = $xp->query('.//d:displayname', $resp)->item(0);
            $name = $nameNode ? trim($nameNode->nodeValue) : '';

            if ($name === '' && $href !== '') {
                $name = urldecode(basename($href));
            }
            if ($name === '') continue;

            $isCollection = $xp->query('.//d:resourcetype/d:collection', $resp);
            $isDir = ($isCollection && $isCollection->length > 0);

            $sizeNode = $xp->query('.//d:getcontentlength', $resp)->item(0);
            $size = $sizeNode ? (int)$sizeNode->nodeValue : 0;

            $items[] = [
                'name' => $name,
                'type' => $isDir ? 'folder' : 'file',
                'size' => $size,
            ];
        }

        return $items;
    }

    public function upload($folder, $fileName, $localPath) 
    {
        $folder = trim(str_replace('\\','/',$folder), '/');
        if ($folder !== '') {
            if (!$this->ensure_folder($folder)) {
                return ['ok'=>false,'error'=>'Gagal menyiapkan folder'];
            }
        }

        $fileName = preg_replace('/[\/\\\\]+/', '-', $fileName);
        $remotePath = ($folder !== '') ? ($folder.'/'.$fileName) : $fileName;

        $url = $this->build_url($remotePath, false);

        $fp = fopen($localPath, 'r');
        if (!$fp) return ['ok'=>false,'error'=>'Cannot open local file'];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_USERPWD        => $this->user . ':' . $this->pass,
            CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
            CURLOPT_PUT            => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_INFILE         => $fp,
            CURLOPT_INFILESIZE     => filesize($localPath),
            CURLOPT_TIMEOUT        => 120,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);

        $resp = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);
        fclose($fp);

        if (!in_array($http, [200,201,204], true)) {
            return ['ok'=>false,'http'=>$http,'error'=>$err,'resp'=>$resp];
        }

        return ['ok'=>true,'remote'=>$remotePath,'http'=>$http];
    }

    public function stream($remotePath)
    {
        // remotePath: contoh "Irban Wilayah 2/FAKAK/boarding_pass_fery.pdf"
        $remotePath = trim(str_replace('\\','/',$remotePath), '/');
        if ($remotePath === '') return ['ok'=>false,'error'=>'Remote path kosong'];

        $url = $this->build_url($remotePath, false);

        // GET raw binary
        $res = $this->curl_exec($url, 'GET', ['Accept: */*'], null, 120);

        if ($res['http'] != 200) {
            return ['ok'=>false,'http'=>$res['http'],'error'=>'GET gagal','debug_url'=>$url];
        }

        // detect content-type
        $ctype = 'application/octet-stream';
        if (preg_match('/Content-Type:\s*([^\r\n]+)/i', $res['headers'], $m)) {
            $ctype = trim($m[1]);
        }

        return ['ok'=>true,'content_type'=>$ctype,'body'=>$res['body']];
    }

    public function delete($remotePath)
    {
        // remotePath: "TPP/file.pdf" atau "Irban Wilayah 2/FAKAK/a.pdf"
        $remotePath = trim(str_replace('\\','/',$remotePath), '/');
        if ($remotePath === '') return ['ok'=>false,'error'=>'Remote path kosong'];

        $url = $this->build_url($remotePath, false);

        $res = $this->curl_exec($url, 'DELETE', [], null, 60);

        // sukses biasanya 204, kadang 200
        if (!in_array($res['http'], [200, 204], true)) {
            return [
                'ok' => false,
                'http' => $res['http'],
                'error' => 'DELETE gagal',
                'debug_url' => $url
            ];
        }

        return ['ok'=>true,'http'=>$res['http']];
    }

    private function ocs_request($endpoint, $method='GET', $data=null)
    {
        $url = 'https://ruangdata.sampangkab.go.id/ocs/v2.php/apps/files_sharing/api/v1/' . ltrim($endpoint,'/');

        $headers = [
            'OCS-APIREQUEST: true',
            'Accept: application/xml'
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_USERPWD        => $this->user . ':' . $this->pass,
            CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 60,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);

        if ($data !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        }

        $resp = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        return ['http'=>$http,'err'=>$err,'resp'=>$resp];
    }

    public function get_public_url($remotePath)
    {
        $remotePath = trim(str_replace('\\','/',$remotePath), '/');
        if ($remotePath === '') return ['ok'=>false,'error'=>'Remote path kosong'];

        // Path absolut di Nextcloud (root folder kamu)
        $path = '/' . ($this->root ? $this->root.'/' : '') . $remotePath;
        $path = preg_replace('#/+#','/',$path);

        // 1) ambil daftar share (pakai path param kalau didukung)
        $check = $this->ocs_request('shares', 'GET', ['path' => $path]);

        if ($check['http'] == 200 && $check['resp']) {
            $xml = @simplexml_load_string($check['resp']);

            if ($xml && (string)$xml->meta->status === 'ok') {

            // normalisasi data share ke array
                $shares = [];

                if (isset($xml->data->element)) {
                    foreach ($xml->data->element as $el) $shares[] = $el;
                } elseif (isset($xml->data->url) || isset($xml->data->path)) {
                // kasus kalau server mengembalikan 1 item langsung
                    $shares[] = $xml->data;
                }

            // 1a) pilih share yang PATH-nya PERSIS sama
                foreach ($shares as $el) {
                    $elPath = (string)($el->path ?? '');
                    $elUrl  = (string)($el->url  ?? '');

                    if ($elPath === $path && $elUrl) {
                        return ['ok'=>true,'url'=>$elUrl,'source'=>'existing_exact'];
                    }
                }
            }
        }

        // 2) kalau belum ada share untuk file tsb → buat share baru
        $create = $this->ocs_request('shares', 'POST', [
            'path' => $path,
            'shareType' => 3,   // public link
            'permissions' => 1  // read-only
        ]);

        if ($create['http'] != 200 || !$create['resp']) {
            return ['ok'=>false,'error'=>'Gagal create share','http'=>$create['http']];
        }

        $xml = @simplexml_load_string($create['resp']);
        if (!$xml || (string)$xml->meta->status !== 'ok') {
            return ['ok'=>false,'error'=>'OCS response tidak ok'];
        }

        $url = (string)$xml->data->url;
        if (!$url) return ['ok'=>false,'error'=>'Public URL kosong'];

        return ['ok'=>true,'url'=>$url,'source'=>'created'];
    }




}
