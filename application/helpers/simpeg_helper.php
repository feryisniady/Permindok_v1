<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Core CURL helper (single entry)
 */
if (!function_exists('simpeg_curl_get_json')) {
    function simpeg_curl_get_json($url, $timeout = 30)
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT        => $timeout,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
        ]);

        $resp = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($resp === false || $http != 200) {
            return [
                'ok'    => false,
                'http'  => $http,
                'error' => $err ?: ('HTTP '.$http),
                'data'  => null
            ];
        }

        $json = json_decode($resp, true);
        if (!is_array($json)) {
            return [
                'ok'    => false,
                'http'  => $http,
                'error' => 'Invalid JSON',
                'data'  => null
            ];
        }

        return [
            'ok'    => true,
            'http'  => $http,
            'error' => null,
            'data'  => $json
        ];
    }
}

/**
 * Check NIP (modal tambah)
 */
if (!function_exists('simpeg_check_nip')) {
    function simpeg_check_nip($nip)
    {
        $nip = preg_replace('/\D/', '', (string)$nip);
        if (strlen($nip) !== 18) {
            return ['ok'=>false,'message'=>'NIP harus 18 digit'];
        }

        $url = "http://103.149.177.161/simpegv2/api/site/checkNIP?nip=".$nip;
        $res = simpeg_curl_get_json($url, 20);

        if (!$res['ok']) {
            return ['ok'=>false,'message'=>'SIMPEG tidak merespon ('.$res['error'].')'];
        }

        $json = $res['data'];
        if (!isset($json['status_code']) || (int)$json['status_code'] !== 200) {
            return ['ok'=>false,'message'=>'NIP tidak ditemukan'];
        }

        $d = $json['data'] ?? [];

        return [
            'ok'            => true,
            'nip'           => $nip,
            'nama'          => $d['nama'] ?? '',
            'jabatan'       => $d['jabatan'] ?? '',
            'unit_kerja'    => $d['unit_kerja'] ?? '',
            'satuan_kerja'  => $d['satuan_kerja'] ?? '',
            'eselon'        => $d['eselon'] ?? '',
            'email'         => $d['email'] ?? ''
        ];
    }
}

/**
 * Ambil semua pegawai (untuk target satker)
 * Loop offset sampai data habis.
 */
if (!function_exists('simpeg_get_all_pegawai')) {
    function simpeg_get_all_pegawai($token, $maxLoop = 80)
    {
        $all = [];
        $offset = 0;

        for ($i = 0; $i < $maxLoop; $i++) {
            $url = "http://103.149.177.161/simpegv2/api/public/get_data_pegawai?offset={$offset}&token={$token}";
            $res = simpeg_curl_get_json($url, 30);

            if (!$res['ok']) break;

            // penting: API kamu formatnya { status_code, data: [ ... ] } atau { data: { data: [ ... ] } }
            // dari contoh sebelumnya, yang benar: $res['data']['data']
            $chunk = $res['data']['data'] ?? [];
            if (empty($chunk)) break;

            $all = array_merge($all, $chunk);
            $offset += count($chunk);

            // stop kalau sudah kecil -> asumsi habis
            if (count($chunk) < 50) break;
        }

        return $all;
    }
}


if (!function_exists('simpeg_normalize_satker')) {
    function simpeg_normalize_satker($val)
    {
        $satker = trim((string)$val);

        // anggap kosong jika null / '' / '-' / 'null'
        if ($satker === '' || $satker === '-' || strtolower($satker) === 'null') {
            return 'TIDAK DIKETAHUI';
        }

        return $satker;
    }
}



if (!function_exists('simpeg_sync_to_cache')) {
    function simpeg_sync_to_cache($db, $pegawaiList, $table = 'tbl_simpeg_cache')
    {
        $now = date('Y-m-d H:i:s');
        $syncKey = date('YmdHis'); // penanda run sync

        $inserted = 0;
        $updated  = 0;

        $db->trans_start();

        foreach ($pegawaiList as $p) {
            $nip = preg_replace('/\D/', '', (string)($p['nip'] ?? ''));
            if (strlen($nip) !== 18) continue;

            $satker = simpeg_normalize_satker($p['satuan_kerja'] ?? ($p['mst_satker'] ?? ''));

            $row = [
                'id_simpeg'     => $p['id_simpeg'] ?? null,
                'nip'           => $nip,
                'nama'          => $p['nama'] ?? '',
                'unit_kerja'    => $p['unit_kerja'] ?? '',
                'satuan_kerja'  => $satker,
                'jabatan'       => $p['jabatan'] ?? '',
                'eselon'        => $p['eselon'] ?? '',
                'email'         => $p['email'] ?? '',
                'sync_key'      => $syncKey,
                'updated_at'    => $now,
            ];

            $exists = $db->select('nip')->from($table)->where('nip', $nip)->limit(1)->get()->row();

            if ($exists) {
                $db->where('nip', $nip)->update($table, $row);
                $updated++;
            } else {
                $row['created_at'] = $now;
                $db->insert($table, $row);
                $inserted++;
            }
        }

        // hapus yang tidak ikut sync run ini = pegawai keluar / tidak ada di endpoint lagi
        $db->where('(sync_key IS NULL OR sync_key !=)', $syncKey, false)->delete($table);
        $deleted = $db->affected_rows();

        $db->trans_complete();

        return [
            'inserted' => $inserted,
            'updated'  => $updated,
            'deleted'  => $deleted,
            'sync_key' => $syncKey,
            'last_sync'=> $now
        ];
    }
}


/**
 * Count target pegawai per satker
 */
if (!function_exists('simpeg_count_by_satker')) {
    function simpeg_count_by_satker($pegawaiList)
    {
        $map = [];
        foreach ($pegawaiList as $p) {
            $satker = trim($p['satuan_kerja'] ?? '');
            if ($satker === '') $satker = '(Tidak diketahui)';

            if (!isset($map[$satker])) $map[$satker] = 0;
            $map[$satker]++;
        }
        return $map;
    }
}

/**
 * Filter pegawai by satker (optional untuk drill-down "belum lapor")
 */
if (!function_exists('simpeg_filter_by_satker')) {
    function simpeg_filter_by_satker($pegawaiList, $satker)
    {
        $out = [];
        foreach ($pegawaiList as $p) {
            if (($p['satuan_kerja'] ?? '') === $satker) $out[] = $p;
        }
        return $out;
    }
}
