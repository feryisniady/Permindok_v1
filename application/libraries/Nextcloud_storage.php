<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Nextcloud_storage {

    /** @var CI_Controller */
    protected $ci;
    protected $cfg;

    public function __construct() {
        $this->ci =& get_instance();
        $this->ci->load->config('nextcloud', true);
        $this->cfg = $this->ci->config->item('nextcloud');

        if (empty($this->cfg['dav_base']) || empty($this->cfg['username']) || empty($this->cfg['password'])) {
            throw new Exception('Nextcloud config incomplete');
        }
    }

    /* =========================
     *  UTILS
     * ========================= */

    protected function safePath($path) {
        $path = trim((string)$path);
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#/+#', '/', $path);
        $path = trim($path, '/');

        // block traversal
        if (strpos($path, '..') !== false) return null;
        return $path;
    }

    protected function encodePath($path) {
        $path = $this->safePath($path);
        if ($path === null) throw new Exception('Invalid path');

        if ($path === '') return '';
        $parts = explode('/', $path);
        $parts = array_map('rawurlencode', $parts);
        return implode('/', $parts);
    }

    protected function buildUrl($relative = '', $isFolder = false) {
        // final: {dav_base}/{username}/{base_folder}/{relative}
        $davBase = rtrim($this->cfg['dav_base'], '/');
        $user    = $this->cfg['username'];
        $base    = trim((string)$this->cfg['base_folder'], '/');

        $rel = $this->safePath($relative);
        if ($rel === null) throw new Exception('Invalid relative path');

        $full = rawurlencode($user) . '/';
        if ($base !== '') $full .= $this->encodePath($base) . '/';
        if ($rel !== '')  $full .= $this->encodePath($rel);

        $url = $davBase . '/' . $full;
        if ($isFolder) $url .= '/';
        return $url;
    }

    protected function curl($method, $url, $headers = [], $body = null, $timeout = null) {
        $timeout = $timeout ?? (int)($this->cfg['timeout'] ?? 60);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_USERPWD        => $this->cfg['username'] . ':' . $this->cfg['password'],
            CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_HTTPHEADER     => array_merge(['User-Agent: CI3-Nextcloud'], $headers),
        ]);

        if (!($this->cfg['verify_ssl'] ?? true)) {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        }

        if ($body !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, $body);

        $raw = curl_exec($ch);
        $err = curl_error($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $hdrSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        if ($raw === false) {
            return ['ok'=>false,'http'=>0,'err'=>$err,'headers'=>'','body'=>''];
        }

        return [
            'ok'      => ($http >= 200 && $http < 300),
            'http'    => $http,
            'err'     => $err,
            'headers' => substr($raw, 0, $hdrSize),
            'body'    => substr($raw, $hdrSize),
        ];
    }

    /* =========================
     *  FOLDER OPS
     * ========================= */

    public function ensureBaseFolder() {
        // ensure base_folder exists
        $base = trim((string)$this->cfg['base_folder'], '/');
        if ($base === '') return true;

        return $this->ensureFolder(''); // will ensure base in ensureFolder logic below
    }

    public function existsFolder($relativeFolder) {
        $url = $this->buildUrl($relativeFolder, true);
        $res = $this->curl('PROPFIND', $url, ['Depth: 0']);
        if ($res['http'] == 207) return true;
        if ($res['http'] == 404) return false;
        return $res['ok'];
    }

    public function mkcol($relativeFolder) {
        $url = $this->buildUrl($relativeFolder, true);
        $res = $this->curl('MKCOL', $url);
        // 201 created, 405 exists, 409 conflict (parent missing)
        return in_array($res['http'], [201, 204, 405], true);
    }

    /**
     * Ensure folder recursive di bawah base_folder.
     * contoh: "2026/DINAS PENDIDIKAN"
     */
    public function ensureFolder($relativeFolder) {
        // pastikan base_folder sendiri ada
        $baseOnly = ''; // folder relative '' berarti root base_folder
        // buat base folder via MKCOL ke url base_folder (tanpa rel)
        // caranya: ensure semua segmen base_folder
        $base = trim((string)$this->cfg['base_folder'], '/');
        if ($base !== '') {
            $partsBase = explode('/', str_replace('\\','/',$base));
            $curr = '';
            foreach ($partsBase as $p) {
                $p = trim($p);
                if ($p === '') continue;
                $curr = ($curr === '') ? $p : ($curr.'/'.$p);
                // trik: sementara set base_folder = ''? nggak usah.
                // lebih simpel: kita build URL manual untuk base creation:
                $url = rtrim($this->cfg['dav_base'], '/')
                    . '/' . rawurlencode($this->cfg['username'])
                    . '/' . $this->encodePath($curr) . '/';

                $res = $this->curl('PROPFIND', $url, ['Depth: 0']);
                if ($res['http'] == 404) {
                    $mk = $this->curl('MKCOL', $url);
                    if (!in_array($mk['http'], [201,204,405], true)) return false;
                }
            }
        }

        $relativeFolder = $this->safePath($relativeFolder);
        if ($relativeFolder === null) return false;
        if ($relativeFolder === '') return true;

        $parts = explode('/', $relativeFolder);
        $curr = '';
        foreach ($parts as $p) {
            $p = trim($p);
            if ($p === '') continue;
            $curr = ($curr === '') ? $p : ($curr.'/'.$p);

            if (!$this->existsFolder($curr)) {
                if (!$this->mkcol($curr)) return false;
            }
        }
        return true;
    }

    /* =========================
     *  FILE OPS
     * ========================= */

    public function upload($relativeFolder, $fileName, $localPath) {
        $relativeFolder = $this->safePath($relativeFolder);
        if ($relativeFolder === null) throw new Exception('Invalid folder');

        $fileName = trim((string)$fileName);
        $fileName = preg_replace('/[\/\\\\]+/', '-', $fileName);
        if ($fileName === '') throw new Exception('Invalid filename');

        if (!is_file($localPath)) throw new Exception('Local file not found');

        // ensure folder dulu
        if ($relativeFolder !== '' && !$this->ensureFolder($relativeFolder)) {
            throw new Exception('Failed to ensure folder');
        }

        $remote = ($relativeFolder !== '') ? ($relativeFolder.'/'.$fileName) : $fileName;
        $url = $this->buildUrl($remote, false);

        $fp = fopen($localPath, 'r');
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_USERPWD        => $this->cfg['username'] . ':' . $this->cfg['password'],
            CURLOPT_HTTPAUTH       => CURLAUTH_BASIC,
            CURLOPT_PUT            => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_INFILE         => $fp,
            CURLOPT_INFILESIZE     => filesize($localPath),
            CURLOPT_CONNECTTIMEOUT => 15,
            CURLOPT_TIMEOUT        => (int)($this->cfg['timeout'] ?? 60),
        ]);

        if (!($this->cfg['verify_ssl'] ?? true)) {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        }

        $raw = curl_exec($ch);
        $err = curl_error($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        fclose($fp);

        if (!in_array($http, [200,201,204], true)) {
            throw new Exception("Upload failed HTTP {$http} {$err}");
        }

        return [
            'remote' => $remote, // relative dari base_folder
            'http'   => $http,
        ];
    }

    public function list($relativeFolder = '') {
        $relativeFolder = $this->safePath($relativeFolder);
        if ($relativeFolder === null) throw new Exception('Invalid folder');

        $url = $this->buildUrl($relativeFolder, true);

        $xml = '<?xml version="1.0"?>
        <d:propfind xmlns:d="DAV:">
          <d:prop>
            <d:displayname/>
            <d:getcontentlength/>
            <d:getlastmodified/>
            <d:resourcetype/>
          </d:prop>
        </d:propfind>';

        $res = $this->curl('PROPFIND', $url, [
            'Depth: 1',
            'Content-Type: application/xml; charset=utf-8',
            'Accept: application/xml',
        ], $xml);

        if ($res['http'] != 207) {
            throw new Exception('PROPFIND failed HTTP '.$res['http']);
        }

        return $this->parseList($res['body']);
    }

    protected function parseList($xmlStr) {
        $xmlStr = ltrim((string)$xmlStr);
        libxml_use_internal_errors(true);

        $dom = new DOMDocument('1.0','UTF-8');
        $ok = $dom->loadXML($xmlStr, LIBXML_NONET | LIBXML_PARSEHUGE);
        if (!$ok) return [];

        $xp = new DOMXPath($dom);
        $xp->registerNamespace('d', 'DAV:');

        $responses = $xp->query('//d:response');
        $items = [];

        foreach ($responses as $resp) {
            $hrefNode = $xp->query('./d:href', $resp)->item(0);
            if (!$hrefNode) continue;

            $nameNode = $xp->query('.//d:displayname', $resp)->item(0);
            $name = $nameNode ? $nameNode->nodeValue : '';

            // skip item folder itu sendiri
            if ($name === '') continue;

            $isCollection = $xp->query('.//d:resourcetype/d:collection', $resp);
            $isDir = ($isCollection && $isCollection->length > 0);

            $sizeNode = $xp->query('.//d:getcontentlength', $resp)->item(0);
            $size = $sizeNode ? (int)$sizeNode->nodeValue : 0;

            $lmNode = $xp->query('.//d:getlastmodified', $resp)->item(0);
            $lm = $lmNode ? $lmNode->nodeValue : null;

            $items[] = [
                'name' => $name,
                'type' => $isDir ? 'folder' : 'file',
                'size' => $size,
                'last_modified' => $lm,
            ];
        }

        return $items;
    }
}
