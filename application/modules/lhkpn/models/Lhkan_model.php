<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Lhkan_model extends CI_Model {

    protected $db_lhkpn;

    public function set_db($db_conn)
    {
        $this->db_lhkpn = $db_conn;
    }

    public function get($table, $data = null, $where = null)
    {
        if ($data != null) {
            return $this->db_lhkpn->get_where($table, $data)->row_array();
        } else {
            return $this->db_lhkpn->get_where($table, $where)->result_array();
        }
    }

    public function update($table, $pk, $id, $data)
    {
        $this->db_lhkpn->where($pk, $id);
        return $this->db_lhkpn->update($table, $data);
    }

    public function insert($table, $data, $batch = false)
    {
        return $batch ? $this->db_lhkpn->insert_batch($table, $data) : $this->db_lhkpn->insert($table, $data);
    }

    public function delete($table, $pk, $id)
    {
        return $this->db_lhkpn->delete($table, [$pk => $id]);
    }

    public function count($table)
    {
        return $this->db_lhkpn->count_all($table);
    }


    public function getMax($table, $field, $kode = null)
    {
        $this->db_lhkpn->select_max($field);
        if ($kode != null) {
            $this->db_lhkpn->like($field, $kode, 'after');
        }
        return $this->db_lhkpn->get($table)->row_array()[$field];
    }
    public function sum($table, $field)
    {
        $this->db_lhkpn->select_sum($field);
        return $this->db_lhkpn->get($table)->row_array()[$field];
    }

    public function min($table, $field, $min)
    {
        $field = $field . ' <=';
        $this->db_lhkpn->where($field, $min);
        return $this->db_lhkpn->get($table)->result_array();
    }


    public function countResponseByCategory($category = "Tidak Wajib LHKPN (Menyampaikan SPT Tahunan)") {
        $this->db_lhkpn->where('status', $category);
        return $this->db_lhkpn->count_all_results('tbl_response');
    }

    public function countResponseByCategory1($category = "Wajib LHKPN (Khusus Pejabat Eselon 2 sampai Eselon 3a)") {
        $this->db_lhkpn->where('status', $category);
        return $this->db_lhkpn->count_all_results('tbl_response');
    }


    /**
     * Sync data ALL SIMPEG ke tbl_simpeg (UPSERT by nip)
     * $pegawaiList = hasil simpeg_get_all_pegawai()
     */
    public function sync_tbl_simpeg($pegawaiList, $sync_key)
    {
        $c_date = date('Y-m-d H:i:s');
        if (empty($pegawaiList)) return 0;

        $db = $this->db_lhkpn;
        $rows = [];

        foreach ($pegawaiList as $p) {
            $nip = preg_replace('/\D/', '', (string)($p['nip'] ?? ''));
            if (strlen($nip) !== 18) continue;

            $rows[] = [
                'nip'        => $nip,
                'nm_pegawai' => $p['nama'] ?? '',
                'mst_unit'   => $p['unit_kerja'] ?? '',
                'mst_satker' => trim($p['satuan_kerja'] ?? '') ?: 'TIDAK DIKETAHUI',
                'sync_key'   => $sync_key,
                'sync_at'    => $c_date
            ];
        }

        if (empty($rows)) return 0;

        $affected = 0;
        $chunkSize = 500;

        foreach (array_chunk($rows, $chunkSize) as $chunk) {
            $values = [];

            foreach ($chunk as $r) {
                $values[] = "(
                    ".$db->escape($r['nip']).",
                    ".$db->escape($r['nm_pegawai']).",
                    ".$db->escape($r['mst_satker']).",
                    ".$db->escape($r['mst_unit']).",
                    ".$db->escape($r['sync_key']).",
                    ".$db->escape($r['sync_at'])."
                )";
            }

            $sql = "
                INSERT INTO tbl_simpeg (nip, nm_pegawai, mst_satker, mst_unit, sync_key, sync_at)
                VALUES ".implode(',', $values)."
                ON DUPLICATE KEY UPDATE
                    nm_pegawai = VALUES(nm_pegawai),
                    mst_satker = VALUES(mst_satker),
                    mst_unit   = VALUES(mst_unit),
                    sync_key   = VALUES(sync_key),
                    sync_at    = VALUES(sync_at)
            ";

            $db->query($sql);
            $affected += $db->affected_rows();
        }

        return $affected;
    }



    /**
     * Matriks rekap per Satker:
     * total_pegawai = tbl_simpeg
     * total_laporan = tbl_response (match by nip_response)
     */
    /*public function get_matriks_laporan()
    {
        $db = $this->db_lhkpn;

        $sql = "
            SELECT
                s.mst_satker,
                COUNT(DISTINCT s.nip) AS total_pegawai,
                COUNT(DISTINCT r.nip_response) AS total_laporan,
                (COUNT(DISTINCT s.nip) - COUNT(DISTINCT r.nip_response)) AS belum_lapor,
                ROUND((COUNT(DISTINCT r.nip_response) / NULLIF(COUNT(DISTINCT s.nip),0)) * 100, 2) AS persen_lapor
            FROM tbl_simpeg s
            LEFT JOIN tbl_response r
                ON r.nip_response = s.nip
            GROUP BY s.mst_satker
            ORDER BY total_pegawai DESC
        ";

        return $db->query($sql)->result_array();
    }*/

    /**
     * List pegawai belum lapor per satker
     */
    public function get_pegawai_belum_lapor($satker)
    {
        $db = $this->db_lhkpn;

        $db->select("s.nip, s.nm_pegawai AS nama, s.mst_satker");
        $db->from("tbl_simpeg s");
        $db->join("tbl_response r", "r.nip_response = s.nip", "left");
        $db->where("s.mst_satker", $satker);
        $db->where("r.nip_response IS NULL", null, false);
        $db->order_by("s.nm_pegawai", "ASC");

        return $db->get()->result_array();
    }



    /*===================================================================================================*/


    // FUNGSI GRAFIK: MENGAMBIL JUMLAH LAPORAN PER SATKER
    public function getGrafikBySatker() {
        $this->db_lhkpn->select('b.mst_satker AS nm_satker, COUNT(a.id_response) AS total_laporan');
        $this->db_lhkpn->join('tbl_simpeg b', 'a.nip_response = b.nip', 'LEFT');
        $this->db_lhkpn->group_by('b.mst_satker');
        $this->db_lhkpn->order_by('total_laporan', 'DESC');
        return $this->db_lhkpn->get('tbl_response a')->result_array();
    }

    public function getMatriksLaporan1() {
        $query = "
        SELECT 
        p.mst_satker AS mst_satker, 
        COUNT(DISTINCT p.nip) AS total_pegawai, 
        COUNT(DISTINCT r.nip_response) AS total_laporan
        FROM tbl_simpeg p
        LEFT JOIN tbl_response r ON p.nip = r.nip_response
        GROUP BY p.mst_satker
        ORDER BY total_pegawai DESC";

        return $this->db_lhkpn->query($query)->result_array();
    }


    
    public function get_matriks_laporan($limit = 10, $start = 0, $searchValue = '', $orderColumn = 0) 
    {
        $query = "
        SELECT 
        p.mst_satker, 
        COUNT(DISTINCT p.nip) AS total_pegawai, 
        COUNT(DISTINCT r.nip_response) AS total_laporan,
        (COUNT(DISTINCT p.nip) - COUNT(DISTINCT r.nip_response)) AS belum_laporan,
        ROUND((COUNT(DISTINCT r.nip_response) / NULLIF(COUNT(DISTINCT p.nip),0)) * 100, 2) AS persen_lapor
        FROM tbl_simpeg p
        LEFT JOIN tbl_response r ON p.nip = r.nip_response
        ";

        // Filtering (search)
        if (!empty($searchValue)) {
            $query .= " WHERE p.mst_satker LIKE '%".$this->db_lhkpn->escape_like_str($searchValue)."%' ";
        }

        $query .= " GROUP BY p.mst_satker ";

        // Sorting
        $columns = ["mst_satker", "total_pegawai", "total_laporan", "belum_laporan", "persen_lapor"];
        if (isset($orderColumn) && isset($orderDir) && !empty($columns[$orderColumn])) {
            $query .= " ORDER BY ".$columns[$orderColumn]." ".$orderDir;
        } else {
            $query .= " ORDER BY total_pegawai DESC"; // Default sorting
        }

        // Pagination (LIMIT)
        // $query .= " LIMIT ".$this->db_lhkpn->escape_str($start).", ".$this->db_lhkpn->escape_str($limit);

        return $this->db_lhkpn->query($query)->result_array();
    }

    // Hitung total data tanpa filtering
    public function countAllMatriks() {
        $query = "SELECT COUNT(DISTINCT mst_satker) AS total FROM tbl_simpeg";
        return $this->db_lhkpn->query($query)->row()->total;
    }

    // Hitung total data setelah filtering
    public function countFilteredMatriks($searchValue) {
        $query = "SELECT COUNT(DISTINCT mst_satker) AS total FROM tbl_simpeg";

        if (!empty($searchValue)) {
            $query .= " WHERE mst_satker LIKE '%".$this->db_lhkpn->escape_like_str($searchValue)."%' ";
        }

        return $this->db_lhkpn->query($query)->row()->total;
    }



    public function getSatker() {
        $query = "SELECT * FROM tbl_simpeg;";
        return $this->db_lhkpn->query($query)->result_array();
    }

    

    public function save_file_metadata($file_name, $file_url, $public_url) {
        $data = [
            'file_name' => $file_name,
            'file_path' => $file_url,
            'public_url' => $public_url,
            'uploaded_at' => date('Y-m-d H:i:s')
        ];
        return $this->db_lhkpn->insert('lhkpn_files', $data);
    }

    public function get_uploaded_files() {
       /* if ($user_id) {
            $this->db->where('user_id', $user_id);
        }*/
        return $this->db_lhkpn->get('tbl_response')->result();
    }

    public function get_batas_waktu()
    {
        $query = $this->db_lhkpn->select('batas_waktu')->from('tbl_konfigurasi_lhkpn')->order_by('id', 'DESC')->limit(1)->get();
        return $query->row();
    }

}
