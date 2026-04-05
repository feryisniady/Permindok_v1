<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Mcsp extends CI_Model
{
    protected $db_mcsp;

    public function set_db($db_conn)
    {
        $this->db_mcsp = $db_conn;
    }

    private function apply_area_filter()
    {
        $id_skpd_login = get_login_skpd();

        if (!is_global_access() && !empty($id_skpd_login)) {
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

    public function get_list_area($tahun)
    {
        $this->db_mcsp->select('id_area, nama_area');
        $this->db_mcsp->from('mcsp_area');
        $this->db_mcsp->where('tahun', $tahun);
        $this->db_mcsp->order_by('nama_area', 'ASC');
        return $this->db_mcsp->get()->result_array();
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

        $this->apply_area_filter($id_skpd_login, $id_roles_login);

        $this->db_mcsp->order_by('asp.urutan, s.urutan, i.urutan, p.id_penilaian', 'ASC');
        $rows = $this->db_mcsp->get()->result_array();

        // susun hierarki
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
        // milik SKPD-nya sendiri (a.id_skpd = id_skpd)
        // multi-SKPD (a.id_skpd = 0) yang punya aspek/sasaran dengan id_skpd login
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

    public function get_dokumen_status($id_penilaian, $id_opd_login = null, $id_roles_login = null)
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
            u.rekomendasi,
            u.id_opd
            ");
        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'LEFT');
        $this->db_mcsp->where('d.id_penilaian', $id_penilaian);

        // 🔹 Filter OPD hanya jika bukan Superadmin / Admin Verifikator
        /*if (!in_array((int)$id_roles_login, [1, 2]) && !empty($id_opd_login)) {
            $this->db_mcsp->where('u.id_opd', $id_opd_login);
        }*/

        // 🔹 Role SKPD → tampilkan hanya data miliknya (tapi tetap tampil meski belum upload)
        if (!empty($id_opd) && !in_array($id_role, [1, 2])) {
            $this->db_mcsp->group_start();
            $this->db_mcsp->where('u.id_opd', $id_opd);
            $this->db_mcsp->or_where('u.id_opd IS NULL', null, false);
            $this->db_mcsp->group_end();
        }

        $this->db_mcsp->order_by('d.id_dokumen', 'ASC');
        return $this->db_mcsp->get()->result_array();
    }



    public function get_rekap_dokumen($tahun, $id_skpd_login = null, $id_roles_login = null)
    {
        $this->db_mcsp->select("
            a.id_area, a.nama_area,
            COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd) AS id_skpd,
            COUNT(DISTINCT d.id_dokumen) AS total_dokumen,
            SUM(CASE WHEN u.path_file <> '' THEN 1 ELSE 0 END) AS diunggah,
            SUM(CASE WHEN (u.path_file IS NULL OR u.path_file = '') THEN 1 ELSE 0 END) AS belum_diunggah,
            SUM(CASE WHEN u.status = '1' THEN 1 ELSE 0 END) AS diterima,
            SUM(CASE WHEN u.status = '2' THEN 1 ELSE 0 END) AS ditolak,
            SUM(
            CASE 
            WHEN u.path_file IS NOT NULL 
            AND u.path_file <> '' 
            AND (u.status IS NULL OR u.status = '0')
            THEN 1 ELSE 0
            END
            ) AS belum_diverifikasi,
            ROUND(
            (SUM(CASE WHEN u.path_file IS NOT NULL AND u.path_file <> '' THEN 1 ELSE 0 END) 
            / COUNT(DISTINCT d.id_dokumen)) * 100, 2
            ) AS progress_upload
            ");
        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'LEFT');
        $this->db_mcsp->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'LEFT');
        $this->db_mcsp->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'LEFT');
        $this->db_mcsp->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'LEFT');
        $this->db_mcsp->join('mcsp_aspek asp', 'asp.id_aspek = s.id_aspek', 'LEFT');
        $this->db_mcsp->join('mcsp_area a', 'a.id_area = asp.id_area', 'LEFT');
        $this->db_mcsp->where('a.tahun', $tahun);

        $this->apply_area_filter($id_skpd_login, $id_roles_login);

        $this->db_mcsp->group_by(['a.id_area', 'a.nama_area']);
        $this->db_mcsp->order_by('a.id_area', 'ASC');
        return $this->db_mcsp->get()->result_array();
    }

    public function get_rekap_grouped($tahun, $id_skpd_login = null, $id_roles_login = null)
    {
        $this->db_mcsp->select("
            COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd) AS id_skpd_final,
            COALESCE(sk.nm_skpd, 'Tanpa SKPD') AS nm_skpd,
            a.id_area, a.nama_area,

            COUNT(DISTINCT d.id_dokumen) AS total_dokumen,

            COUNT(DISTINCT CASE WHEN u_last.path_file <> '' THEN d.id_dokumen END) AS diunggah,
            COUNT(DISTINCT CASE WHEN (u_last.path_file IS NULL OR u_last.path_file = '') THEN d.id_dokumen END) AS belum_diunggah,

            COUNT(DISTINCT CASE WHEN u_last.status = '1' THEN d.id_dokumen END) AS diterima,
            COUNT(DISTINCT CASE WHEN u_last.status = '2' THEN d.id_dokumen END) AS ditolak,
            COUNT(DISTINCT CASE 
            WHEN u_last.path_file IS NOT NULL 
            AND u_last.path_file <> '' 
            AND (u_last.status IS NULL OR u_last.status = '0')
            THEN d.id_dokumen END
            ) AS belum_diverifikasi,

            ROUND(
            (COUNT(DISTINCT CASE WHEN u_last.path_file <> '' THEN d.id_dokumen END) 
            / COUNT(DISTINCT d.id_dokumen)) * 100, 2
            ) AS progress_upload
            ");

        $this->db_mcsp->from('mcsp_dokumen d');

        // subquery upload terakhir (supaya status terakhir yang diambil)
        $this->db_mcsp->join("
            (
            SELECT u1.*
            FROM mcsp_upload u1
            INNER JOIN (
            SELECT id_dokumen, MAX(id_upload) AS last_upload
            FROM mcsp_upload
            GROUP BY id_dokumen
            ) u2 ON u1.id_upload = u2.last_upload
            ) AS u_last
            ", 'u_last.id_dokumen = d.id_dokumen', 'LEFT');

        $this->db_mcsp->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'LEFT');
        $this->db_mcsp->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'LEFT');
        $this->db_mcsp->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'LEFT');
        $this->db_mcsp->join('mcsp_aspek asp', 'asp.id_aspek = s.id_aspek', 'LEFT');
        $this->db_mcsp->join('mcsp_area a', 'a.id_area = asp.id_area', 'LEFT');
        $this->db_mcsp->join('skpd sk', 'sk.id_skpd = COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd)', 'LEFT');

        $this->db_mcsp->where('a.tahun', $tahun);
        $this->apply_area_filter($id_skpd_login, $id_roles_login);

        $this->db_mcsp->group_by(['id_skpd_final', 'a.id_area', 'nm_skpd']);
        $this->db_mcsp->order_by('a.id_area', 'ASC');
        $result = $this->db_mcsp->get()->result_array();

        // === SUSUN HASIL REKAP (TIDAK DIUBAH STRUKTUR) ===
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

            foreach (['total_dokumen', 'diunggah', 'belum_diunggah', 'diterima', 'ditolak', 'belum_diverifikasi'] as $key) {
                $rekap[$skpd]['subtotal'][$key] += (int)$row[$key];
            }
        }

        return $rekap;
    }

    public function get_detail_belum_upload($id_area, $id_skpd = null)
    {
        $this->db_mcsp->select("
            o.*,
            o.id_skpd,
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


    /**
     * 🔹 Simpan hasil verifikasi dokumen + log aktivitas
     */
    public function simpan_verifikasi($id_upload, $status, $catatan = null)
    {
        $id_user = get_login_user_id();

        // update status upload
        $this->db_mcsp->where('id_upload', $id_upload)->update('mcsp_upload', [
            'status' => $status,
            'catatan_verifikator' => $catatan,
            'verifikator_id' => $id_user,
            'tanggal_verifikasi' => date('Y-m-d H:i:s')
        ]);

        // simpan log
        $this->db_mcsp->insert('mcsp_log_verifikasi', [
            'id_upload' => $id_upload,
            'status' => $status,
            'catatan' => $catatan,
            'id_verifikator' => $id_user,
            'tanggal' => date('Y-m-d H:i:s')
        ]);

        return $this->db_mcsp->affected_rows() > 0;
    }


    /**
    * 🔹 Ambil semua log verifikasi berdasarkan id_upload
    */
    public function get_catatan_by_upload($id_upload)
    {
        return $this->db_mcsp
        ->select('
            l.id_log,
            l.status_verifikasi,
            l.catatan,
            l.rekomendasi,
            l.nama_verifikator,
            l.waktu_verifikasi,
            l.ip_address
            ')
        ->from('mcsp_verifikasi_log l')
        ->where('l.id_upload', $id_upload)
        ->order_by('l.waktu_verifikasi', 'DESC')
        ->get()
        ->result_array();
    }

    public function get_filtered_rekap($start = null, $end = null, $id_area = null)
    {
        $this->db_mcsp->select("
            a.id_area, a.nama_area,
            COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd) AS id_skpd,
            COUNT(DISTINCT d.id_dokumen) AS total_dokumen,
            SUM(CASE WHEN u.path_file <> '' THEN 1 ELSE 0 END) AS diunggah,
            SUM(CASE WHEN (u.path_file IS NULL OR u.path_file = '') THEN 1 ELSE 0 END) AS belum_diunggah,
            SUM(CASE WHEN u.status = '1' THEN 1 ELSE 0 END) AS diterima,
            SUM(CASE WHEN u.status = '2' THEN 1 ELSE 0 END) AS ditolak,
            SUM(
            CASE 
            WHEN u.path_file IS NOT NULL 
            AND u.path_file <> '' 
            AND (u.status IS NULL OR u.status = '0')
            THEN 1 ELSE 0
            END
            ) AS belum_diverifikasi
            ");
        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'LEFT');
        $this->db_mcsp->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'LEFT');
        $this->db_mcsp->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'LEFT');
        $this->db_mcsp->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'LEFT');
        $this->db_mcsp->join('mcsp_aspek asp', 'asp.id_aspek = s.id_aspek', 'LEFT');
        $this->db_mcsp->join('mcsp_area a', 'a.id_area = asp.id_area', 'LEFT');

        if ($id_area) {
            $this->db_mcsp->where('a.id_area', $id_area);
        }

        if ($start && $end) {
            $this->db_mcsp->where('u.uploaded_at >=', $start . ' 00:00:00');
            $this->db_mcsp->where('u.uploaded_at <=', $end . ' 23:59:59');
        }

        $this->db_mcsp->group_by(['a.id_area', 'a.nama_area']);
        $this->db_mcsp->order_by('a.id_area', 'ASC');
        return $this->db_mcsp->get()->result_array();
    }

    public function get_pic_skpd($id_skpd)
    {
        $this->db->select('nama, no_wa');
        $this->db->from('users');
        $this->db->where('id_skpd', $id_skpd);
        // $this->db->where('is_pic', 1); // hanya PIC aktif
        $this->db->where('is_active', 1); // hanya akun aktif
        return $this->db->get()->result_array();
    }

    /*Code Tanggal 02112025*/

    public function get_rekap_grouped_with_summary($tahun, $id_skpd_login = null, $id_roles_login = null)
    {
        $rekap = $this->get_rekap_grouped($tahun, $id_skpd_login, $id_roles_login);

        $summary = [
            'total_dokumen' => 0,
            'diunggah' => 0,
            'belum_diunggah' => 0,
            'diterima' => 0,
            'ditolak' => 0,
            'belum_diverifikasi' => 0,
            'persentase_upload' => 0,
            'persentase_blm_verifikasi' => 0,
            'persentase_verifikasi' => 0,
            'persentase_diterima' => 0,
            'persentase_ditolak' => 0
        ];

        // hitung total agregat global
        foreach ($rekap as $data) {
            $subtotal = $data['subtotal'];
            foreach ($summary as $key => $v) {
                if (isset($subtotal[$key])) {
                    $summary[$key] += $subtotal[$key];
                }
            }
        }

        // Hitung persentase
        $total          = max($summary['total_dokumen'], 1);
        $uploaded       = $summary['diunggah'];
        $belum_upload   = max($summary['total_dokumen'], 1) - $summary['diunggah'];
        $verified       = $summary['diterima'] + $summary['ditolak'];
        $waiting        = $summary['belum_diverifikasi'];

        $summary['persentase_upload']          = round(($uploaded / $total) * 100, 2);
        $summary['persentase_blm_verifikasi']  = round(($waiting / $total) * 100, 2);
        $summary['persentase_verifikasi']      = round(($verified / $total) * 100, 2);
        $summary['persentase_diterima']        = $uploaded > 0 ? round(($summary['diterima'] / $uploaded) * 100, 2) : 0;
        $summary['persentase_ditolak']         = $uploaded > 0 ? round(($summary['ditolak'] / $uploaded)*100,2):0;

        return [
            'rekap' => $rekap,
            'summary' => $summary
        ];
    }

    
    /*Infografis*/
    public function get_rekap_area_filtered($tahun = null, $start_date = null, $end_date = null, $id_area = null)
    {
        $db = $this->db_mcsp ?? $this->db;

        $db->select("
            a.nama_area,
            COUNT(d.id_dokumen) AS total_dokumen,
            SUM(CASE WHEN u.id_upload IS NOT NULL THEN 1 ELSE 0 END) AS diunggah,
            SUM(CASE WHEN u.status = 1 THEN 1 ELSE 0 END) AS diterima,
            SUM(CASE WHEN u.status = 2 THEN 1 ELSE 0 END) AS ditolak,
            SUM(CASE WHEN u.status = 0 THEN 1 ELSE 0 END) AS belum_verif
            ");
        $db->from('mcsp_dokumen d');
        $db->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'left');
        $db->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'left');
        $db->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'left');
        $db->join('mcsp_aspek asp', 'asp.id_aspek = s.id_aspek', 'left');
        $db->join('mcsp_area a', 'a.id_area = asp.id_area', 'left');

        // agregasi upload per OPD
        $db->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'left');

        if ($tahun)      $db->where('a.tahun', (int)$tahun);
        if ($start_date) $db->where('DATE(u.uploaded_at) >=', $start_date);
        if ($end_date)   $db->where('DATE(u.uploaded_at) <=', $end_date);
        if ($id_area)    $db->where('a.id_area', (int)$id_area);

        $db->group_by('a.id_area, a.nama_area');
        $rows = $db->get()->result_array();

        $out = ['rows' => [], 'total' => ['total'=>0,'upload'=>0,'ok'=>0,'no'=>0,'wait'=>0]];
        foreach ($rows as $r) {
            $nm    = $r['nama_area'] ?: 'Tidak Teridentifikasi';
            $total = (int)$r['total_dokumen'];
            $up    = (int)$r['diunggah'];
            $ok    = (int)$r['diterima'];
            $no    = (int)$r['ditolak'];
            $wait  = (int)$r['belum_verif'];
            $prog  = $total > 0 ? round(($up / $total) * 100, 2) : 0;

            $out['rows'][] = [
                'nama_area' => $nm,
                'total'     => $total,
                'upload'    => $up,
                'ok'        => $ok,
                'no'        => $no,
                'wait'      => $wait,
                'progress'  => $prog
            ];

            $out['total']['total']  += $total;
            $out['total']['upload'] += $up;
            $out['total']['ok']     += $ok;
            $out['total']['no']     += $no;
            $out['total']['wait']   += $wait;
        }

        // urutkan progress desc
        usort($out['rows'], function($a,$b){
            if ($a['progress'] == $b['progress']) return 0;
            return ($a['progress'] < $b['progress']) ? 1 : -1;
        });

        return $out;
    }

    public function get_rekap_area_filtered_group($tahun = null, $start_date = null, $end_date = null, $id_area = null)
    {
        $db = $this->db_mcsp ?? $this->db;

        $db->select("
            sk.nm_skpd,
            a.nama_area,
            COUNT(d.id_dokumen) AS total_dokumen,
            SUM(CASE WHEN u.id_upload IS NOT NULL THEN 1 ELSE 0 END) AS diunggah,
            SUM(CASE WHEN u.status = 1 THEN 1 ELSE 0 END) AS diterima,
            SUM(CASE WHEN u.status = 2 THEN 1 ELSE 0 END) AS ditolak,
            SUM(CASE WHEN u.status = 0 THEN 1 ELSE 0 END) AS belum_verif
            ");
        $db->from('mcsp_dokumen d');
        $db->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'left');
        $db->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'left');
        $db->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'left');
        $db->join('mcsp_aspek asp', 'asp.id_aspek = s.id_aspek', 'left');
        $db->join('mcsp_area a', 'a.id_area = asp.id_area', 'left');
        $db->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'left');
        $db->join('skpd sk', 'sk.id_skpd = u.id_opd', 'left');

        if ($tahun)      $db->where('a.tahun', (int)$tahun);
        if ($start_date) $db->where('DATE(u.uploaded_at) >=', $start_date);
        if ($end_date)   $db->where('DATE(u.uploaded_at) <=', $end_date);
        if ($id_area)    $db->where('a.id_area', (int)$id_area);

        // grup per SKPD & Area
        $db->group_by(['sk.id_skpd', 'a.id_area']);
        $db->order_by('sk.nm_skpd, a.nama_area', 'ASC');

        $rows = $db->get()->result_array();

        $out = ['rows' => [], 'total' => ['total'=>0,'upload'=>0,'ok'=>0,'no'=>0,'wait'=>0]];
        foreach ($rows as $r) {
        // tampilkan gabungan SKPD + Area
            $nm = trim(($r['nm_skpd'] ?: 'Tidak Teridentifikasi') . ' – ' . ($r['nama_area'] ?: 'Tanpa Area'));
            $total = (int)$r['total_dokumen'];
            $up    = (int)$r['diunggah'];
            $ok    = (int)$r['diterima'];
            $no    = (int)$r['ditolak'];
            $wait  = (int)$r['belum_verif'];
            $prog  = $total > 0 ? round(($up / $total) * 100, 2) : 0;

            $out['rows'][] = [
                'nama_area' => $nm,
                'total'     => $total,
                'upload'    => $up,
                'ok'        => $ok,
                'no'        => $no,
                'wait'      => $wait,
                'progress'  => $prog
            ];

            $out['total']['total']  += $total;
            $out['total']['upload'] += $up;
            $out['total']['ok']     += $ok;
            $out['total']['no']     += $no;
            $out['total']['wait']   += $wait;
        }

        // urutkan progress tertinggi
        usort($out['rows'], function($a, $b){
            if ($a['progress'] == $b['progress']) return 0;
            return ($a['progress'] < $b['progress']) ? 1 : -1;
        });

        return $out;
    }

    public function get_rekap_publik($tahun)
    {
        $this->db_mcsp->select("
            a.id_area, a.nama_area,
            COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd) AS id_skpd,
            COUNT(DISTINCT d.id_dokumen) AS total_dokumen,
            SUM(CASE WHEN u.path_file <> '' THEN 1 ELSE 0 END) AS diunggah,
            SUM(CASE WHEN (u.path_file IS NULL OR u.path_file = '') THEN 1 ELSE 0 END) AS belum_diunggah,
            SUM(CASE WHEN u.status = '1' THEN 1 ELSE 0 END) AS diterima,
            SUM(CASE WHEN u.status = '2' THEN 1 ELSE 0 END) AS ditolak,
            SUM(
            CASE 
            WHEN u.path_file IS NOT NULL 
            AND u.path_file <> '' 
            AND (u.status IS NULL OR u.status = '0')
            THEN 1 ELSE 0
            END
            ) AS belum_diverifikasi,
            ROUND(
            (SUM(CASE WHEN u.path_file IS NOT NULL AND u.path_file <> '' THEN 1 ELSE 0 END) 
            / COUNT(DISTINCT d.id_dokumen)) * 100, 2
            ) AS progress_upload
            ");
        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen', 'LEFT');
        $this->db_mcsp->join('mcsp_penilaian p', 'p.id_penilaian = d.id_penilaian', 'LEFT');
        $this->db_mcsp->join('mcsp_indikator i', 'i.id_indikator = p.id_indikator', 'LEFT');
        $this->db_mcsp->join('mcsp_sasaran s', 's.id_sasaran = i.id_sasaran', 'LEFT');
        $this->db_mcsp->join('mcsp_aspek asp', 'asp.id_aspek = s.id_aspek', 'LEFT');
        $this->db_mcsp->join('mcsp_area a', 'a.id_area = asp.id_area', 'LEFT');
        $this->db_mcsp->where('a.tahun', $tahun);

        $this->db_mcsp->group_by(['a.id_area', 'a.nama_area']);
        $this->db_mcsp->order_by('a.id_area', 'ASC');
        return $this->db_mcsp->get()->result_array();
    }

    
    public function get_monitoring_upload_auto($tahun)
    {
        // Ambil SKPD pengampu dari struktur MCSP
        $pengampu = $this->db_mcsp
        ->query("
            SELECT DISTINCT COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd) AS id_skpd
            FROM mcsp_dokumen d
            LEFT JOIN mcsp_penilaian p ON p.id_penilaian = d.id_penilaian
            LEFT JOIN mcsp_indikator i ON i.id_indikator = p.id_indikator
            LEFT JOIN mcsp_sasaran s ON s.id_sasaran = i.id_sasaran
            LEFT JOIN mcsp_aspek asp ON asp.id_aspek = s.id_aspek
            LEFT JOIN mcsp_area a ON a.id_area = asp.id_area
            WHERE a.tahun = ?
            ", [$tahun])->result_array();

        if (empty($pengampu)) return [];

        $id_pengampu = array_column($pengampu, 'id_skpd');

        // Query utama monitoring
        $sql = "
        SELECT 
        COALESCE(sk.id_skpd, asp.id_skpd, a.id_skpd) AS id_skpd,
        COALESCE(sk.nm_skpd, 'Tidak Teridentifikasi') AS nm_skpd,
        COUNT(DISTINCT d.id_dokumen) AS total_dokumen,

        COUNT(DISTINCT CASE WHEN u.path_file <> '' THEN u.id_dokumen END) AS diunggah,

        MAX(u.uploaded_at) AS last_upload,

        COUNT(DISTINCT CASE 
            WHEN DATE(u.uploaded_at) BETWEEN DATE_SUB(CURDATE(), INTERVAL 5 DAY) 
            AND CURDATE() THEN u.id_dokumen END
            ) AS total_5hari
        FROM mcsp_dokumen d
        LEFT JOIN mcsp_penilaian p ON p.id_penilaian = d.id_penilaian
        LEFT JOIN mcsp_indikator i ON i.id_indikator = p.id_indikator
        LEFT JOIN mcsp_sasaran s ON s.id_sasaran = i.id_sasaran
        LEFT JOIN mcsp_aspek asp ON asp.id_aspek = s.id_aspek
        LEFT JOIN mcsp_area a ON a.id_area = asp.id_area
        LEFT JOIN mcsp_upload u ON u.id_dokumen = d.id_dokumen
        LEFT JOIN skpd sk ON sk.id_skpd = COALESCE(s.id_skpd, asp.id_skpd, a.id_skpd)
        WHERE a.tahun = ?
        GROUP BY id_skpd, nm_skpd
        ORDER BY total_5hari DESC
        ";

        $result = $this->db_mcsp->query($sql, [$tahun])->result_array();

        // Hitung selisih & status
        foreach ($result as &$r) {

            // Hitung selisih hari upload terakhir
            if (!empty($r['last_upload'])) {
                $last = new DateTime($r['last_upload']);
                $now  = new DateTime();
                $r['days_ago'] = $last->diff($now)->days;
            } else {
                $r['days_ago'] = null;
            }

            // LOGIC STATUS BARU
            if ($r['diunggah'] >= $r['total_dokumen']) {
            $r['status'] = 'Selesai';                       // Semua dokumen sudah terupload
            } elseif (!empty($r['last_upload']) && $r['days_ago'] <= 5) {
                    $r['status'] = 'Aktif';                         // Ada kegiatan upload < 5 hari
                } else {
                    $r['status'] = 'Tidak Aktif';                   // Tidak upload dalam 5 hari
                }
            }

        return $result;
    }

}
