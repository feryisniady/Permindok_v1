<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Mcsp extends CI_Model
{
    protected $db_mcsp;

    public function set_db($db_conn)
    {
        $this->db_mcsp = $db_conn;
    }

    private function apply_area_filter($id_skpd_login, $id_roles_login)
    {
        if (!is_global_access($id_roles_login) && !empty($id_skpd_login)) {
            $this->db_mcsp->group_start();
            $this->db_mcsp->where('a.id_skpd', $id_skpd_login);
            $this->db_mcsp->or_where('asp.id_skpd', $id_skpd_login);
            $this->db_mcsp->or_where('s.id_skpd', $id_skpd_login);
            $this->db_mcsp->group_end();
        }
    }

    public function get_all($table, $data = null, $where = null)
    {
        if ($data != null) {
            return $this->db_mcsp->get_where($table, $data)->row_array();
        } else {
            return $this->db_mcsp->get_where($table, $where)->result_array();
        }
    }

    public function get_by_id($table, $where)
    {
        return $this->db_mcsp->get_where($table, $where)->row_array();
    }

    public function insert($table, $data)
    {
        $this->db_mcsp->insert($table, $data);
        return $this->db_mcsp->insert_id();
    }

    public function update($table, $data, $where)
    {
        $this->db_mcsp->where($where);
        return $this->db_mcsp->update($table, $data);
    }

    public function delete($table, $where)
    {
        $this->db_mcsp->where($where);
        return $this->db_mcsp->delete($table);
    }

    
    /** 🔹 Ambil list area untuk tab pills */
    public function get_area_list($tahun)
    {
        return $this->db_mcsp
        ->select('id_area, nama_area')
        ->where('tahun', $tahun)
        ->order_by('urutan', 'ASC')
        ->get('mcsp_area')
        ->result_array();
    }

    /** 🔹 Ambil nama area spesifik */
    public function get_area_name($id_area)
    {
        return $this->db_mcsp
        ->select('nama_area')
        ->where('id_area', $id_area)
        ->get('mcsp_area')
        ->row_array();
    }

    public function get_hierarki_area($id_area, $tahun, $id_skpd_login = null, $id_roles_login = null)
    {
        $this->db_mcsp->select("
            a.id_area, a.nama_area,
            asp.id_aspek, asp.nama_aspek, asp.id_skpd AS skpd_aspek,
            s.id_sasaran, s.nama_sasaran, s.id_skpd AS skpd_sasaran,
            i.id_indikator, i.kode_indikator, i.nama_indikator,
            p.id_penilaian, p.kode_penilaian, p.nama_penilaian, p.kriteria_penilaian
            ");
        $this->db_mcsp->from('mcsp_area a');
        $this->db_mcsp->join('mcsp_aspek asp', 'asp.id_area = a.id_area', 'LEFT');
        $this->db_mcsp->join('mcsp_sasaran s', 's.id_aspek = asp.id_aspek', 'LEFT');
        $this->db_mcsp->join('mcsp_indikator i', 'i.id_sasaran = s.id_sasaran', 'LEFT');
        $this->db_mcsp->join('mcsp_penilaian p', 'p.id_indikator = i.id_indikator', 'LEFT');

        $this->db_mcsp->where('a.id_area', $id_area);
        $this->db_mcsp->where('a.tahun', $tahun);

        // ✅ Filter hanya kalau BUKAN superadmin
        if (!empty($id_roles_login) && strtolower($id_roles_login) != 'superadmin' && !empty($id_skpd_login)) {
            $this->db_mcsp->group_start();
            $this->db_mcsp->where('a.id_skpd', $id_skpd_login);
            $this->db_mcsp->or_where('asp.id_skpd', $id_skpd_login);
            $this->db_mcsp->or_where('s.id_skpd', $id_skpd_login);
            $this->db_mcsp->group_end();
        }

        // $this->apply_area_filter($id_skpd_login, $id_roles_login);

        $this->db_mcsp->order_by('asp.urutan, s.urutan, i.urutan, p.id_penilaian', 'ASC');
        $rows = $this->db_mcsp->get()->result_array();

        // 🔹 Susun hasilnya jadi hierarki
        $data = [];
        foreach ($rows as $r) {
            $id_aspek = $r['id_aspek'];
            $id_sasaran = $r['id_sasaran'];
            $id_indikator = $r['id_indikator'];

            if (!isset($data[$id_aspek])) {
                $data[$id_aspek] = [
                    'nama_aspek' => $r['nama_aspek'],
                    'sasaran' => []
                ];
            }

            if ($id_sasaran && !isset($data[$id_aspek]['sasaran'][$id_sasaran])) {
                $data[$id_aspek]['sasaran'][$id_sasaran] = [
                    'nama_sasaran' => $r['nama_sasaran'],
                    'indikator' => []
                ];
            }

            if ($id_indikator && !isset($data[$id_aspek]['sasaran'][$id_sasaran]['indikator'][$id_indikator])) {
                $data[$id_aspek]['sasaran'][$id_sasaran]['indikator'][$id_indikator] = [
                    'kode_indikator' => $r['kode_indikator'],
                    'nama_indikator' => $r['nama_indikator'],
                    'penilaian' => []
                ];
            }

            if ($r['id_penilaian']) {
                $data[$id_aspek]['sasaran'][$id_sasaran]['indikator'][$id_indikator]['penilaian'][] = [
                    'id_penilaian' => $r['id_penilaian'],
                    'kode_penilaian' => $r['kode_penilaian'],
                    'nama_penilaian' => $r['nama_penilaian'],
                    'kriteria_penilaian' => $r['kriteria_penilaian']
                ];
            }
        }

        return $data;
    }


    public function get_all_area($tahun)
    {
        return $this->db_mcsp
        ->select('nama_area, MIN(id_area) as id_area, MIN(id_skpd) as id_skpd')
        ->where('tahun', $tahun)
        ->group_by('nama_area')
        ->order_by('id_area', 'ASC')
        ->get('mcsp_area')
        ->result_array();
    }

    public function get_area_by_skpd($tahun, $id_skpd)
    {
        // Superadmin → tampilkan semua area
        if (empty($id_skpd)) {
            return $this->db_mcsp
            ->where('tahun', $tahun)
            ->order_by('urutan', 'ASC')
            ->get('mcsp_area')
            ->result_array();
        }

        // SKPD login → tampilkan area:
        // 1️⃣ milik SKPD-nya sendiri (a.id_skpd = id_skpd)
        // 2️⃣ multi-SKPD (a.id_skpd = 0) yang punya aspek/sasaran dengan id_skpd login
        $sql = "
        SELECT DISTINCT a.id_area, a.nama_area, a.id_skpd, a.tahun
        FROM mcsp_area a
        LEFT JOIN mcsp_aspek asp ON asp.id_area = a.id_area
        LEFT JOIN mcsp_sasaran s ON s.id_aspek = asp.id_aspek
        WHERE a.tahun = ?
        AND (
            a.id_skpd = ?
            OR (
                a.id_skpd = 0
                AND (
                    asp.id_skpd = ?
                    OR s.id_skpd = ?
                    )
                )
            )
        ORDER BY a.urutan ASC
        ";

        return $this->db_mcsp->query($sql, [$tahun, $id_skpd, $id_skpd, $id_skpd])->result_array();
    }


    /*public function get_area_by_skpd($tahun, $id_skpd)
    {
        // Jika session id_skpd kosong (misal superadmin)
        if (empty($id_skpd)) {
            return $this->db_mcsp
            ->where('tahun', $tahun)
            ->order_by('urutan', 'ASC')
            ->get('mcsp_area')
            ->result_array();
        }

        // Jika ada id_skpd dari login OPD
        return $this->db_mcsp
        ->where('tahun', $tahun)
        ->group_start()
        ->where('id_skpd', 0)
        ->or_where('id_skpd IS NULL')
        ->group_end()
        ->order_by('urutan', 'ASC')
        ->get('mcsp_area')
        ->result_array();
    }
    */


    public function get_dokumen_by_penilaian($id_penilaian)
    {
        return $this->db_mcsp
        ->where('id_penilaian', $id_penilaian)
        ->order_by('id_dokumen', 'ASC')
        ->get('mcsp_dokumen')
        ->result_array();
    }


    // --- SIMPAN UPLOAD BARU / UPDATE ---
    public function save_upload($data)
    {
        $exists = $this->db_mcsp
        ->where('id_dokumen', $data['id_dokumen'])
        ->where('id_opd', $data['id_opd'])
        ->get('mcsp_upload')->row();

        if ($exists) {
            $this->db_mcsp->where('id_upload', $exists->id_upload)->update('mcsp_upload', $data);
        } else {
            $this->db_mcsp->insert('mcsp_upload', $data);
        }
        return true;
    }

    public function get_dokumen_status($id_penilaian, $id_opd = null)
    {
        $this->db_mcsp->select("
            d.id_dokumen,
            d.nama_dokumen,
            d.jenis_file,
            u.id_upload,
            u.nama_file,
            u.path_file,
            COALESCE(u.status, 'belum') AS status,
            u.catatan_admin,
            u.rekomendasi
            ");
        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen AND u.id_opd = ' . (int)$id_opd, 'LEFT');
        $this->db_mcsp->where('d.id_penilaian', $id_penilaian);
        $this->db_mcsp->order_by('d.id_dokumen', 'ASC');
        return $this->db_mcsp->get()->result_array();
    }


    /*public function get_rekap_dokumen($tahun, $id_skpd_login = null, $role_login = null)
    {
        $sql = "
        SELECT 
        a.id_area,
        a.nama_area,
        COALESCE(a.id_skpd, s.id_skpd, a.id_skpd) AS id_skpd_final,
        COALESCE(o.nm_skpd, sk1.nm_skpd, sk2.nm_skpd, 'Tanpa SKPD') AS nm_skpd,

        COUNT(d.id_dokumen) AS total_dokumen,

        SUM(CASE 
            WHEN u.id_dokumen IS NOT NULL 
            AND u.path_file IS NOT NULL 
            AND u.path_file <> '' 
            THEN 1 ELSE 0 
            END) AS diunggah,

        SUM(CASE 
            WHEN u.id_dokumen IS NULL 
            OR u.path_file IS NULL 
            OR u.path_file = '' 
            THEN 1 ELSE 0 
            END) AS belum_diunggah,

        SUM(CASE WHEN u.status = '1' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN u.status = '2' THEN 1 ELSE 0 END) AS ditolak,
        SUM(CASE WHEN u.status = '0' OR u.status IS NULL THEN 1 ELSE 0 END) AS belum_diverifikasi

        FROM mcsp_dokumen d
        LEFT JOIN mcsp_upload u ON u.id_dokumen = d.id_dokumen
        LEFT JOIN mcsp_penilaian p ON d.id_penilaian = p.id_penilaian
        LEFT JOIN mcsp_indikator i ON p.id_indikator = i.id_indikator
        LEFT JOIN mcsp_sasaran s ON i.id_sasaran = s.id_sasaran
        LEFT JOIN mcsp_aspek asp ON s.id_aspek = asp.id_aspek
        LEFT JOIN mcsp_area a ON asp.id_area = a.id_area

        LEFT JOIN skpd o   ON a.id_skpd = o.id_skpd
        LEFT JOIN skpd sk1 ON s.id_skpd = sk1.id_skpd
        LEFT JOIN skpd sk2 ON a.id_skpd = sk2.id_skpd

        WHERE a.tahun = ?
        GROUP BY a.id_area, a.nama_area, nm_skpd
        ORDER BY a.id_area ASC
        ";

        $result = $this->db_mcsp->query($sql, [$tahun])->result_array();

        // 🔹 Alih-alih digabungkan ke array agregat, biarkan list row tampil
        // agar bisa diakses id_area di view
        return $result;
    }*/

    /*public function get_rekap_grouped($tahun, $id_skpd_login = null, $role_login = null)
    {
        $sql = "
        SELECT 
        o.id_skpd,
        o.nm_skpd,
        a.id_area,
        a.nama_area,

        COUNT(d.id_dokumen) AS total_dokumen,

        SUM(CASE 
            WHEN u.id_dokumen IS NOT NULL 
            AND u.path_file IS NOT NULL 
            AND u.path_file <> '' 
            THEN 1 ELSE 0 
            END) AS diunggah,

        SUM(CASE 
            WHEN u.id_dokumen IS NULL 
            OR u.path_file IS NULL 
            OR u.path_file = '' 
            THEN 1 ELSE 0 
            END) AS belum_diunggah,

        SUM(CASE WHEN u.status = '1' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN u.status = '2' THEN 1 ELSE 0 END) AS ditolak,
        SUM(CASE WHEN u.status = '0' OR u.status IS NULL THEN 1 ELSE 0 END) AS belum_diverifikasi

        FROM mcsp_dokumen d
        LEFT JOIN mcsp_upload u ON u.id_dokumen = d.id_dokumen
        LEFT JOIN mcsp_penilaian p ON d.id_penilaian = p.id_penilaian
        LEFT JOIN mcsp_indikator i ON p.id_indikator = i.id_indikator
        LEFT JOIN mcsp_sasaran s ON i.id_sasaran = s.id_sasaran
        LEFT JOIN mcsp_aspek asp ON s.id_aspek = asp.id_aspek
        LEFT JOIN mcsp_area a ON asp.id_area = a.id_area
        LEFT JOIN skpd o ON a.id_skpd = o.id_skpd
        WHERE a.tahun = ?
        GROUP BY o.id_skpd, a.id_area
        ORDER BY o.id_skpd, a.id_area
        ";

        $result = $this->db_mcsp->query($sql, [$tahun])->result_array();

        //Susun jadi grouped per SKPD
        $rekap = [];
        foreach ($result as $row) {
            $skpd = $row['nm_skpd'] ?: 'Tanpa SKPD';
            if (!isset($rekap[$skpd])) {
                $rekap[$skpd] = [
                    'areas' => [],
                    'subtotal' => [
                        'total_dokumen' => 0,
                        'diunggah' => 0,
                        'belum_diunggah' => 0,
                        'diterima' => 0,
                        'ditolak' => 0,
                        'belum_diverifikasi' => 0,
                    ]
                ];
            }

            $rekap[$skpd]['areas'][] = $row;
            $rekap[$skpd]['subtotal']['total_dokumen'] += $row['total_dokumen'];
            $rekap[$skpd]['subtotal']['diunggah'] += $row['diunggah'];
            $rekap[$skpd]['subtotal']['belum_diunggah'] += $row['belum_diunggah'];
            $rekap[$skpd]['subtotal']['diterima'] += $row['diterima'];
            $rekap[$skpd]['subtotal']['ditolak'] += $row['ditolak'];
            $rekap[$skpd]['subtotal']['belum_diverifikasi'] += $row['belum_diverifikasi'];
        }

        return $rekap;
    }*/

    /*public function get_rekap_grouped($tahun, $id_skpd_login = null, $role_login = null)
    {
        $sql = "
        SELECT 
        COALESCE(a.id_skpd, s.id_skpd, a.id_skpd) AS id_skpd_final,
        COALESCE(o.nm_skpd, sk1.nm_skpd, sk2.nm_skpd, 'Tanpa SKPD') AS nm_skpd,
        a.id_area,
        a.nama_area,

        COUNT(d.id_dokumen) AS total_dokumen,

        SUM(CASE 
            WHEN u.id_dokumen IS NOT NULL 
            AND u.path_file IS NOT NULL 
            AND u.path_file <> '' 
            THEN 1 ELSE 0 
            END) AS diunggah,

        SUM(CASE 
            WHEN u.id_dokumen IS NULL 
            OR u.path_file IS NULL 
            OR u.path_file = '' 
            THEN 1 ELSE 0 
            END) AS belum_diunggah,

        SUM(CASE WHEN u.status = '1' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN u.status = '2' THEN 1 ELSE 0 END) AS ditolak,
        SUM(CASE WHEN u.status = '0' OR u.status IS NULL THEN 1 ELSE 0 END) AS belum_diverifikasi

        FROM mcsp_dokumen d
        LEFT JOIN mcsp_upload u ON u.id_dokumen = d.id_dokumen
        LEFT JOIN mcsp_penilaian p ON d.id_penilaian = p.id_penilaian
        LEFT JOIN mcsp_indikator i ON p.id_indikator = i.id_indikator
        LEFT JOIN mcsp_sasaran s ON i.id_sasaran = s.id_sasaran
        LEFT JOIN mcsp_aspek asp ON s.id_aspek = asp.id_aspek
        LEFT JOIN mcsp_area a ON asp.id_area = a.id_area

        LEFT JOIN skpd o   ON a.id_skpd = o.id_skpd
        LEFT JOIN skpd sk1 ON s.id_skpd = sk1.id_skpd
        LEFT JOIN skpd sk2 ON a.id_skpd = sk2.id_skpd

        WHERE a.tahun = ?
        GROUP BY id_skpd_final, a.id_area, nm_skpd
        ORDER BY a.id_area ASC;
        ";

        $result = $this->db_mcsp->query($sql, [$tahun])->result_array();

        $rekap = [];
        foreach ($result as $row) {
            $skpd = $row['nm_skpd'] ?: 'Tanpa SKPD';
            if (!isset($rekap[$skpd])) {
                $rekap[$skpd] = [
                    'areas' => [],
                    'subtotal' => [
                        'total_dokumen' => 0,
                        'diunggah' => 0,
                        'belum_diunggah' => 0,
                        'diterima' => 0,
                        'ditolak' => 0,
                        'belum_diverifikasi' => 0,
                    ]
                ];
            }

            $rekap[$skpd]['areas'][] = $row;
            $rekap[$skpd]['subtotal']['total_dokumen'] += $row['total_dokumen'];
            $rekap[$skpd]['subtotal']['diunggah'] += $row['diunggah'];
            $rekap[$skpd]['subtotal']['belum_diunggah'] += $row['belum_diunggah'];
            $rekap[$skpd]['subtotal']['diterima'] += $row['diterima'];
            $rekap[$skpd]['subtotal']['ditolak'] += $row['ditolak'];
            $rekap[$skpd]['subtotal']['belum_diverifikasi'] += $row['belum_diverifikasi'];
        }

        return $rekap;
    }*/

    public function get_rekap_dokumen($tahun, $id_skpd_login = null, $id_roles_login = null)
    {
        $sql = "
        SELECT 
        a.id_area,
        a.nama_area,
        COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd) AS id_skpd,
        COUNT(DISTINCT d.id_dokumen) AS total_dokumen,

        SUM(CASE 
            WHEN u.id_dokumen IS NOT NULL 
            AND u.path_file IS NOT NULL 
            AND u.path_file <> '' 
            THEN 1 ELSE 0 
            END) AS diunggah,

        SUM(CASE 
            WHEN u.id_dokumen IS NULL 
            OR u.path_file IS NULL 
            OR u.path_file = '' 
            THEN 1 ELSE 0 
            END) AS belum_diunggah,

        SUM(CASE WHEN u.status = '1' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN u.status = '2' THEN 1 ELSE 0 END) AS ditolak,
        SUM(CASE WHEN (u.status = '0' OR u.status IS NULL) THEN 1 ELSE 0 END) AS belum_diverifikasi
        FROM mcsp_dokumen d
        LEFT JOIN mcsp_upload u ON u.id_dokumen = d.id_dokumen
        LEFT JOIN mcsp_penilaian p ON d.id_penilaian = p.id_penilaian
        LEFT JOIN mcsp_indikator i ON p.id_indikator = i.id_indikator
        LEFT JOIN mcsp_sasaran s ON i.id_sasaran = s.id_sasaran
        LEFT JOIN mcsp_aspek asp ON s.id_aspek = asp.id_aspek
        LEFT JOIN mcsp_area a ON asp.id_area = a.id_area
        WHERE a.tahun = ?
        ";

        // 🔹 Filter untuk OPD login (bukan superadmin)
        if ($id_roles_login !== 1 && !empty($id_skpd_login)) {
            $sql .= "
                AND (
                a.id_skpd = {$id_skpd_login}
                OR asp.id_skpd = {$id_skpd_login}
                OR s.id_skpd = {$id_skpd_login}
            )";
        }


        // $this->apply_area_filter($id_skpd_login, $id_roles_login);

        $sql .= "
        GROUP BY a.id_area, a.nama_area
        ORDER BY a.id_area ASC
        ";

        return $this->db_mcsp->query($sql, [$tahun])->result_array();
    }


    public function get_rekap_grouped($tahun, $id_skpd_login = null, $id_roles_login = null)
    {
        $sql = "
        SELECT 
        COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd) AS id_skpd_final,
        COALESCE(sk.nm_skpd, 'Tanpa SKPD') AS nm_skpd,
        a.id_area,
        a.nama_area,
        COUNT(DISTINCT d.id_dokumen) AS total_dokumen,

        SUM(CASE 
            WHEN u.id_dokumen IS NOT NULL 
            AND u.path_file IS NOT NULL 
            AND u.path_file <> '' 
            THEN 1 ELSE 0 
            END) AS diunggah,

        SUM(CASE 
            WHEN u.id_dokumen IS NULL 
            OR u.path_file IS NULL 
            OR u.path_file = '' 
            THEN 1 ELSE 0 
            END) AS belum_diunggah,

        SUM(CASE WHEN u.status = '1' THEN 1 ELSE 0 END) AS diterima,
        SUM(CASE WHEN u.status = '2' THEN 1 ELSE 0 END) AS ditolak,
        SUM(CASE WHEN (u.status = '0' OR u.status IS NULL) THEN 1 ELSE 0 END) AS belum_diverifikasi
        FROM mcsp_dokumen d
        LEFT JOIN mcsp_upload u ON u.id_dokumen = d.id_dokumen
        LEFT JOIN mcsp_penilaian p ON d.id_penilaian = p.id_penilaian
        LEFT JOIN mcsp_indikator i ON p.id_indikator = i.id_indikator
        LEFT JOIN mcsp_sasaran s ON i.id_sasaran = s.id_sasaran
        LEFT JOIN mcsp_aspek asp ON s.id_aspek = asp.id_aspek
        LEFT JOIN mcsp_area a ON asp.id_area = a.id_area
        LEFT JOIN skpd sk ON sk.id_skpd = COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd)
        WHERE a.tahun = ?
        ";

        // 🔹 Filter untuk OPD login (bukan superadmin)
        if (strtolower($id_roles_login) !== 'superadmin' && !empty($id_skpd_login)) {
            $sql .= "
                AND (
                a.id_skpd = {$id_skpd_login}
                OR asp.id_skpd = {$id_skpd_login}
                OR s.id_skpd = {$id_skpd_login}
            )";
        }

        // $this->apply_area_filter($id_skpd_login, $id_roles_login);


        $sql .= "
        GROUP BY id_skpd_final, a.id_area, nm_skpd
        ORDER BY a.id_area ASC
        ";

        $result = $this->db_mcsp->query($sql, [$tahun])->result_array();

        // 🔹 Susun array grouped per SKPD
        $rekap = [];
        foreach ($result as $row) {
            $skpd = $row['nm_skpd'] ?: 'Tanpa SKPD';
            if (!isset($rekap[$skpd])) {
                $rekap[$skpd] = [
                    'areas' => [],
                    'subtotal' => [
                        'total_dokumen' => 0,
                        'diunggah' => 0,
                        'belum_diunggah' => 0,
                        'diterima' => 0,
                        'ditolak' => 0,
                        'belum_diverifikasi' => 0,
                    ]
                ];
            }

            $rekap[$skpd]['areas'][] = $row;
            $rekap[$skpd]['subtotal']['total_dokumen'] += $row['total_dokumen'];
            $rekap[$skpd]['subtotal']['diunggah'] += $row['diunggah'];
            $rekap[$skpd]['subtotal']['belum_diunggah'] += $row['belum_diunggah'];
            $rekap[$skpd]['subtotal']['diterima'] += $row['diterima'];
            $rekap[$skpd]['subtotal']['ditolak'] += $row['ditolak'];
            $rekap[$skpd]['subtotal']['belum_diverifikasi'] += $row['belum_diverifikasi'];
        }

        return $rekap;
    }



    public function get_detail_belum_upload($id_area, $id_skpd = null)
    {
        $this->db_mcsp->select("
            a.id_area,
            d.id_dokumen,
            d.nama_dokumen,
            p.nama_penilaian,
            i.nama_indikator,
            s.nama_sasaran,
            COALESCE(u.path_file, '-') AS path_file,
            COALESCE(u.status, 'Belum Diunggah') AS status
            ");
        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_penilaian p', 'd.id_penilaian = p.id_penilaian', 'LEFT');
        $this->db_mcsp->join('mcsp_indikator i', 'p.id_indikator = i.id_indikator', 'LEFT');
        $this->db_mcsp->join('mcsp_sasaran s', 'i.id_sasaran = s.id_sasaran', 'LEFT');
        $this->db_mcsp->join('mcsp_aspek asp', 's.id_aspek = asp.id_aspek', 'LEFT');
        $this->db_mcsp->join('mcsp_area a', 'asp.id_area = a.id_area', 'LEFT');
        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'LEFT');
        $this->db_mcsp->join('skpd o', 'a.id_skpd = o.id_skpd', 'LEFT');

        $this->db_mcsp->where('a.id_area', $id_area);
        $this->db_mcsp->group_start()
        ->where('u.path_file IS NULL')
        ->or_where('u.path_file', '')
        ->group_end();

        if (!empty($id_skpd)) {
            $this->db_mcsp->group_start();
            $this->db_mcsp->where('a.id_skpd', $id_skpd);
            $this->db_mcsp->or_where('s.id_skpd', $id_skpd);
            $this->db_mcsp->or_where('a.id_skpd', $id_skpd);
            $this->db_mcsp->group_end();
        }

        $this->db_mcsp->order_by('d.id_dokumen', 'ASC');
        return $this->db_mcsp->get()->result_array();
    }







}
