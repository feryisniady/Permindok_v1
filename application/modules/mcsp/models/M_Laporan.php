<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Laporan extends CI_Model
{
    protected $db_mcsp;

    public function set_db($db_conn)
    {
        $this->db_mcsp = $db_conn;
    }

    /** Reusable: ambil list SKPD untuk filter */
    public function get_list_skpd()
    {
        return $this->db_mcsp->select('id_skpd, nm_skpd')
        ->from('skpd')
        ->order_by('nm_skpd', 'ASC')
        ->get()->result_array();
    }

    public function get_list_area()
    {
        return $this->db_mcsp->select('id_area, nama_area')
        ->from('mcsp_area')
        ->order_by('nama_area', 'ASC')
        ->get()->result_array();
    }

    /**
     * Code 1
     * Laporan hierarki per SKPD dengan filter status.
     * $status: 'all' | 'belum' | 'sudah'
     * NB: apply_area_filter($id_skpd_login, $id_roles_login) dipanggil dari controller (opsional)
     */
    public function get_laporan_dokumen_hirarki($tahun, $id_skpd = null, $status = 'all')
    {
        $db = $this->db_mcsp;

        $db->select("
            sk.id_skpd, COALESCE(sk.nm_skpd, 'Tanpa SKPD') AS nm_skpd,
            a.id_area, a.nama_area,
            asp.id_aspek, asp.nama_aspek,
            s.id_sasaran, s.nama_sasaran,
            i.id_indikator, i.nama_indikator,
            p.id_penilaian, p.nama_penilaian,
            d.id_dokumen, d.nama_dokumen,
            u.path_file, u.status AS status_upload
            ");
        $db->from('mcsp_dokumen d');
        $db->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'LEFT');
        $db->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'LEFT');
        $db->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'LEFT');
        $db->join('mcsp_aspek asp', 'asp.id_aspek = s.id_aspek', 'LEFT');
        $db->join('mcsp_area a', 'a.id_area = asp.id_area', 'LEFT');
        $db->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'LEFT');
        $db->join('skpd sk', 'sk.id_skpd = COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd)', 'LEFT');

        $db->where('a.tahun', (int)$tahun);
        if (!empty($id_skpd)) {
            $db->where('sk.id_skpd', (int)$id_skpd);
        }

        // Filter status
        if ($status === 'belum') {
            $db->where("(u.path_file IS NULL OR u.path_file = '')", null, false);
        } elseif ($status === 'sudah') {
            $db->where("(u.path_file IS NOT NULL AND u.path_file <> '')", null, false);
        }

        $db->order_by('sk.nm_skpd, a.id_area, asp.id_aspek, s.id_sasaran, i.id_indikator, p.id_penilaian, d.id_dokumen', 'ASC');

        $rows = $db->get()->result_array();

        // Grouping → struktur hierarki
        $tree = [];
        $summary = [
            'total_dokumen' => 0,
            'sudah' => 0,
            'belum' => 0,
        ];

        foreach ($rows as $r) {
            $skpd = $r['nm_skpd'] ?: 'Tanpa SKPD';
            $status_upload = (!empty($r['path_file'])) ? 'sudah' : 'belum';

            if (!isset($tree[$skpd])) $tree[$skpd] = [];
            if (!isset($tree[$skpd][$r['nama_area']])) $tree[$skpd][$r['nama_area']] = [];
            if (!isset($tree[$skpd][$r['nama_area']][$r['nama_aspek']])) $tree[$skpd][$r['nama_area']][$r['nama_aspek']] = [];
            if (!isset($tree[$skpd][$r['nama_area']][$r['nama_aspek']][$r['nama_sasaran']])) $tree[$skpd][$r['nama_area']][$r['nama_aspek']][$r['nama_sasaran']] = [];
            if (!isset($tree[$skpd][$r['nama_area']][$r['nama_aspek']][$r['nama_sasaran']][$r['nama_indikator']])) $tree[$skpd][$r['nama_area']][$r['nama_aspek']][$r['nama_sasaran']][$r['nama_indikator']] = [];
            if (!isset($tree[$skpd][$r['nama_area']][$r['nama_aspek']][$r['nama_sasaran']][$r['nama_indikator']][$r['nama_penilaian']])) $tree[$skpd][$r['nama_area']][$r['nama_aspek']][$r['nama_sasaran']][$r['nama_indikator']][$r['nama_penilaian']] = [];

            $tree[$skpd][$r['nama_area']][$r['nama_aspek']][$r['nama_sasaran']][$r['nama_indikator']][$r['nama_penilaian']][] = [
                'id_dokumen' => $r['id_dokumen'],
                'nama_dokumen' => $r['nama_dokumen'],
                'status' => $status_upload, // 'sudah'|'belum'
            ];

            $summary['total_dokumen']++;
            $summary[$status_upload]++;
        }

        // Hitung persen
        $summary['persen'] = $summary['total_dokumen'] > 0
        ? round(($summary['sudah'] / $summary['total_dokumen']) * 100, 2)
        : 0;

        return ['tree' => $tree, 'summary' => $summary];
    }

    /**
     * Code 2
     * Laporan hierarki per SKPD dengan filter status.
     * $status: 'all' | 'belum' | 'sudah'
     * NB: apply_area_filter($id_skpd_login, $id_roles_login) dipanggil dari controller (opsional)
     */
    /*public function get_laporan_hirarki($tahun, $id_skpd = null, $status = 'ALL')
    {
        $db = $this->db_mcsp;

        $db->select("
            sk.id_skpd, COALESCE(sk.nm_skpd, 'Tanpa SKPD') AS nm_skpd,
            a.id_area, a.nama_area,
            asp.id_aspek, asp.nama_aspek,
            s.id_sasaran, s.nama_sasaran,
            i.id_indikator, i.nama_indikator,
            p.id_penilaian, p.nama_penilaian,
            d.id_dokumen, d.nama_dokumen,
            u.path_file, u.status AS status_upload
            ");
        $db->from('mcsp_dokumen d');
        $db->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'LEFT');
        $db->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'LEFT');
        $db->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'LEFT');
        $db->join('mcsp_aspek asp', 'asp.id_aspek = s.id_aspek', 'LEFT');
        $db->join('mcsp_area a', 'a.id_area = asp.id_area', 'LEFT');
        $db->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'LEFT');
        $db->join('skpd sk', 'sk.id_skpd = COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd)', 'LEFT');
        $db->where('a.tahun', (int)$tahun);

        if (!empty($id_skpd)) {
            $db->where('sk.id_skpd', (int)$id_skpd);
        }

        // Filter status
        $status = strtolower($status);
        if ($status === 'belum') {
            $db->where("(u.path_file IS NULL OR u.path_file = '')", null, false);
        } elseif ($status === 'sudah') {
            $db->where("(u.path_file IS NOT NULL AND u.path_file <> '')", null, false);
        }

        $db->order_by('sk.nm_skpd, a.id_area, asp.id_aspek, s.id_sasaran, i.id_indikator, p.id_penilaian, d.id_dokumen', 'ASC');

        $rows = $db->get()->result_array();

        // === Bentuk Hierarki ===
        $rekap = [];
        $summary = [
            'total_dokumen' => 0,
            'sudah_upload' => 0,
            'belum_upload' => 0,
        ];

        foreach ($rows as $r) {
            $skpd = $r['nm_skpd'] ?: 'Tanpa SKPD';
            $status_upload = (!empty($r['path_file'])) ? 'sudah_upload' : 'belum_upload';

            // Inisialisasi grup
            if (!isset($rekap[$skpd])) {
                $rekap[$skpd] = ['areas' => []];
            }

            $rekap[$skpd]['areas'][] = [
                'nama_area' => $r['nama_area'],
                'nama_aspek' => $r['nama_aspek'],
                'nama_sasaran' => $r['nama_sasaran'],
                'nama_indikator' => $r['nama_indikator'],
                'nama_penilaian' => $r['nama_penilaian'],
                'dokumen' => [[
                    'nama_dokumen' => $r['nama_dokumen'],
                    'path_file' => $r['path_file']
                ]]
            ];

            $summary['total_dokumen']++;
            $summary[$status_upload]++;
        }

        // Persentase capaian
        $summary['persentase'] = $summary['total_dokumen'] > 0
        ? round(($summary['sudah_upload'] / $summary['total_dokumen']) * 100, 2)
        : 0;

        return ['rekap' => $rekap, 'summary' => $summary];
    }*/

    public function get_laporan_hirarki($tahun, $id_skpd = null, $status = 'ALL', $id_area = null)
    {
        $db = $this->db_mcsp;

        $db->select("
            sk.id_skpd,
            COALESCE(sk.nm_skpd, 'Tanpa SKPD') AS nm_skpd,
            a.id_area, a.nama_area,
            asp.id_aspek, asp.nama_aspek,
            s.id_sasaran, s.nama_sasaran,
            i.id_indikator, i.nama_indikator,
            p.id_penilaian, p.nama_penilaian,
            d.id_dokumen, d.nama_dokumen,
            u.path_file,
            u.status AS status_upload
            ");

        $db->from('mcsp_dokumen d');
        $db->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'LEFT');
        $db->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'LEFT');
        $db->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'LEFT');
        $db->join('mcsp_aspek asp', 'asp.id_aspek = s.id_aspek', 'LEFT');
        $db->join('mcsp_area a', 'a.id_area = asp.id_area', 'LEFT');
        $db->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'LEFT');

        // SKPD PENGAMPU
        $db->join(
            'skpd sk',
            'sk.id_skpd = COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd)',
            'LEFT'
        );

        $db->where('a.tahun', (int)$tahun);

        // FILTER SKPD
        if (!empty($id_skpd)) {
            $db->where('sk.id_skpd', (int)$id_skpd);
        }

        // FILTER AREA FITUR BARU
        if (!empty($id_area)) {
            $db->where('a.id_area', (int)$id_area);
        }

        // FILTER STATUS
        $status = strtolower($status);

        if ($status === 'belum') {
            $db->where("(u.path_file IS NULL OR u.path_file = '')", null, false);
        } elseif ($status === 'sudah') {
            $db->where("(u.path_file <> '')", null, false);
        } elseif ($status === 'sudah_verif') {
            $db->where_in('u.status', array('1', '2'));
            $db->where("(u.path_file <> '')", null, false);
        } elseif ($status === 'belum_verif') {
            $db->where("(u.status IS NULL OR u.status = '0')", null, false);
            $db->where("(u.path_file <> '')", null, false);
        }

        $db->order_by("
            sk.nm_skpd,
            a.id_area,
            asp.id_aspek,
            s.id_sasaran,
            i.id_indikator,
            p.id_penilaian,
            d.id_dokumen
            ", 'ASC');

        $rows = $db->get()->result_array();

        // =======================================
        // === BENTUK HIERARKI (NO DUPLIKAT) ====
        // =======================================

        $rekap = array();
        $summary = array(
            'total_dokumen' => 0,
            'sudah_upload'  => 0,
            'belum_upload'  => 0
        );

        foreach ($rows as $r) {

            // 1. SKPD
            $skpd = $r['nm_skpd'];
            if (!isset($rekap[$skpd])) {
                $rekap[$skpd] = array('areas' => array());
            }

            // 2. AREA
            $areaKey = $r['id_area'];
            if (!isset($rekap[$skpd]['areas'][$areaKey])) {
                $rekap[$skpd]['areas'][$areaKey] = array(
                    'nama_area' => $r['nama_area'],
                    'aspek'     => array()
                );
            }

            // 3. ASPEK
            $aspekKey = $r['id_aspek'];
            if (!isset($rekap[$skpd]['areas'][$areaKey]['aspek'][$aspekKey])) {
                $rekap[$skpd]['areas'][$areaKey]['aspek'][$aspekKey] = array(
                    'nama_aspek' => $r['nama_aspek'],
                    'sasaran'    => array()
                );
            }

            // 4. SASARAN
            $sasKey = $r['id_sasaran'];
            if (!isset($rekap[$skpd]['areas'][$areaKey]['aspek'][$aspekKey]['sasaran'][$sasKey])) {
                $rekap[$skpd]['areas'][$areaKey]['aspek'][$aspekKey]['sasaran'][$sasKey] = array(
                    'nama_sasaran' => $r['nama_sasaran'],
                    'indikator'    => array()
                );
            }

            // 5. INDIKATOR
            $indKey = $r['id_indikator'];
            if (!isset($rekap[$skpd]['areas'][$areaKey]['aspek'][$aspekKey]['sasaran'][$sasKey]['indikator'][$indKey])) {
                $rekap[$skpd]['areas'][$areaKey]['aspek'][$aspekKey]['sasaran'][$sasKey]['indikator'][$indKey] = array(
                    'nama_indikator' => $r['nama_indikator'],
                    'penilaian'      => array()
                );
            }

            // 6. PENILAIAN
            $penKey = $r['id_penilaian'];
            if (!isset($rekap[$skpd]['areas'][$areaKey]['aspek'][$aspekKey]['sasaran'][$sasKey]['indikator'][$indKey]['penilaian'][$penKey])) {
                $rekap[$skpd]['areas'][$areaKey]['aspek'][$aspekKey]['sasaran'][$sasKey]['indikator'][$indKey]['penilaian'][$penKey] = array(
                    'nama_penilaian' => $r['nama_penilaian'],
                    'dokumen'        => array()
                );
            }

            // 7. DOKUMEN
            $rekap[$skpd]['areas'][$areaKey]['aspek'][$aspekKey]['sasaran'][$sasKey]['indikator'][$indKey]['penilaian'][$penKey]['dokumen'][] = array(
                'nama_dokumen' => $r['nama_dokumen'],
                'path_file'    => $r['path_file']
            );

            // Summary
            $summary['total_dokumen']++;
            if (!empty($r['path_file'])) {
                $summary['sudah_upload']++;
            } else {
                $summary['belum_upload']++;
            }
        }

        $total = max($summary['total_dokumen'], 1);
        $summary['persentase'] = round(($summary['sudah_upload'] / $total) * 100, 2);

        return array(
            'rekap'   => $rekap,
            'summary' => $summary
        );
    }



    /*CODE ORIGINAL*/
    /*public function get_laporan_tabel($tahun, $id_skpd = null, $status = 'ALL')
    {
        $this->db_mcsp->select("
            sk.nm_skpd AS nama_skpd,
            p.nama_penilaian,
            i.nama_indikator AS kriteria_penilaian,
            d.nama_dokumen AS dokumen_pendukung,
            IF(u.path_file IS NULL OR u.path_file = '', 'belum_upload', 'sudah_upload') AS status_upload
            ");
        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'left');
        $this->db_mcsp->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'left');
        $this->db_mcsp->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'left');
        $this->db_mcsp->join('mcsp_aspek a', 'a.id_aspek = s.id_aspek', 'left');
        $this->db_mcsp->join('mcsp_area ar', 'ar.id_area = a.id_area', 'left');
        $this->db_mcsp->join('skpd sk', 'sk.id_skpd = COALESCE(a.id_skpd, s.id_skpd)', 'left');
        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'left');
        $this->db_mcsp->where('ar.tahun', $tahun);

        if ($id_skpd) {
            $this->db_mcsp->where('sk.id_skpd', $id_skpd);
        }
        if ($status === 'sudah') {
            $this->db_mcsp->where("u.path_file <>", "");
        } elseif ($status === 'belum') {
            $this->db_mcsp->where("(u.path_file IS NULL OR u.path_file = '')");
        }

        $this->db_mcsp->order_by('sk.nm_skpd', 'ASC');
        return $this->db_mcsp->get()->result_array();
    }*/

    /*Code Lama*/

    /*public function get_laporan_tabel($tahun, $id_skpd = null, $status = 'all')
    {
    // Normalisasi status biar konsisten
        $status = strtolower($status);

        $this->db_mcsp->select("
            sk.nm_skpd AS nama_skpd,
            p.nama_penilaian,
            i.nama_indikator AS kriteria_penilaian,
            d.nama_dokumen AS dokumen_pendukung,

            -- Status upload (hanya lihat ada file atau tidak)
            CASE 
            WHEN u.path_file IS NULL OR u.path_file = '' 
            THEN 'belum_upload'
            ELSE 'sudah_upload'
            END AS status_upload,

            -- Status verifikasi:
            --  - belum_upload  : belum unggah sama sekali
            --  - belum_verif   : sudah upload tapi status masih 0 / NULL
            --  - diterima      : status = 1
            --  - ditolak       : status = 2
            CASE 
            WHEN u.path_file IS NULL OR u.path_file = '' 
            THEN 'belum_upload'
            WHEN u.status = '1' 
            THEN 'diterima'
            WHEN u.status = '2' 
            THEN 'ditolak'
            WHEN u.path_file <> '' 
            AND (u.status IS NULL OR u.status = '0')
            THEN 'belum_verif'
            ELSE 'belum_upload'
            END AS status_verifikasi
            ");

        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'left');
        $this->db_mcsp->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'left');
        $this->db_mcsp->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'left');
        $this->db_mcsp->join('mcsp_aspek a', 'a.id_aspek = s.id_aspek', 'left');
        $this->db_mcsp->join('mcsp_area ar', 'ar.id_area = a.id_area', 'left');

        // SKPD pengampu: pakai COALESCE seperti rekap lain
        $this->db_mcsp->join(
            'skpd sk',
            'sk.id_skpd = COALESCE(s.id_skpd, a.id_skpd, ar.id_skpd)',
            'left'
        );

        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'left');
        $this->db_mcsp->where('ar.tahun', $tahun);

        if (!empty($id_skpd)) {
            $this->db_mcsp->where('sk.id_skpd', (int)$id_skpd);
        }

        // === FILTER STATUS ===
        if ($status === 'sudah') {
            // Sudah upload (apapun status verif)
            $this->db_mcsp->where("u.path_file <> ''");

        } elseif ($status === 'belum') {
            // Belum upload sama sekali
            $this->db_mcsp->where("(u.path_file IS NULL OR u.path_file = '')");

        } elseif ($status === 'sudah_verif') {
            // Sudah di-verifikasi (diterima/ditolak) dan file ada
            $this->db_mcsp->where_in('u.status', array('1','2'));
            $this->db_mcsp->where("u.path_file <> ''");

        } elseif ($status === 'belum_verif') {
            // Sudah upload tapi belum diverifikasi
            $this->db_mcsp->where("(u.status IS NULL OR u.status = '0')");
            $this->db_mcsp->where("u.path_file <> ''");

        } else {
            // 'all' atau apapun → tidak tambah filter
        }

    
        $this->db_mcsp->order_by('sk.nm_skpd', 'ASC');
        $this->db_mcsp->order_by('p.nama_penilaian', 'ASC');

        return $this->db_mcsp->get()->result_array();
    }*/

    public function get_laporan_tabel($tahun, $id_skpd = null, $status = 'all', $id_area = null)
    {
        $status = strtolower($status);

        $this->db_mcsp->select("
            sk.nm_skpd AS nama_skpd,
            ar.nama_area,
            p.id_penilaian,
            p.kode_penilaian,
            p.nama_penilaian,
            i.nama_indikator AS kriteria_penilaian,
            d.nama_dokumen AS dokumen_pendukung,

            CASE 
            WHEN u.path_file IS NULL OR u.path_file='' 
            THEN 'belum_upload'
            ELSE 'sudah_upload'
            END AS status_upload,

            CASE 
            WHEN u.path_file IS NULL OR u.path_file='' 
            THEN 'belum_upload'
            WHEN u.status='1' THEN 'diterima'
            WHEN u.status='2' THEN 'ditolak'
            WHEN u.path_file <> '' AND (u.status IS NULL OR u.status='0')
            THEN 'belum_verif'
            END AS status_verifikasi
            ");

        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'left');
        $this->db_mcsp->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'left');
        $this->db_mcsp->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'left');
        $this->db_mcsp->join('mcsp_aspek a', 'a.id_aspek = s.id_aspek', 'left');
        $this->db_mcsp->join('mcsp_area ar', 'ar.id_area = a.id_area', 'left');

        // SKPD pengampu
        $this->db_mcsp->join('skpd sk', 'sk.id_skpd = COALESCE(s.id_skpd,a.id_skpd,ar.id_skpd)', 'left');

        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'left');
        $this->db_mcsp->where('ar.tahun', $tahun);

        if (!empty($id_skpd)) {
            $this->db_mcsp->where('sk.id_skpd', $id_skpd);
        }

        if (!empty($id_area)) {
            $this->db_mcsp->where('ar.id_area', $id_area);
        }

        // ========== FILTER STATUS ==========
        if ($status === 'sudah') {
            $this->db_mcsp->where("u.path_file <> ''");

        } elseif ($status === 'diterima') {

            $this->db_mcsp->where("u.status", '1');
            $this->db_mcsp->where("(u.path_file IS NOT NULL AND u.path_file <> '')", null, false);

        } elseif ($status === 'ditolak') {
            $this->db_mcsp->where("u.status", '2');
            $this->db_mcsp->where("(u.path_file IS NOT NULL AND u.path_file <> '')", null, false);

        } elseif ($status === 'belum') {
            $this->db_mcsp->where("(u.path_file IS NULL OR u.path_file='')");

        } elseif ($status === 'sudah_verif') {
            $this->db_mcsp->where_in('u.status', ['1','2']);
            $this->db_mcsp->where("u.path_file <> ''");

        } elseif ($status === 'belum_verif') {
            $this->db_mcsp->where("(u.status IS NULL OR u.status='0')");
            $this->db_mcsp->where("u.path_file <> ''");
        }

        $this->db_mcsp->order_by('sk.nm_skpd','ASC');
        $this->db_mcsp->order_by('p.id_penilaian','ASC');

        return $this->db_mcsp->get()->result_array();
    }




}
