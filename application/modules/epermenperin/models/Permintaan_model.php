<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Permintaan_model extends CI_Model
{
    /** @var CI_DB_query_builder */
    protected $db_permintaan;

    public function set_db($db_conn)
    {
        $this->db_permintaan = $db_conn;
    }

    public function get_permintaan($id)
    {
        return $this->db_permintaan->from('trx_permintaan')->where('id_permintaan', (int)$id)->get()->row_array();
    }

    public function slug_folder($str, $maxLen = 60)
    {
        $str = trim((string)$str);
        $str = str_replace(['/', '\\'], ' ', $str);
        $str = preg_replace('/\s+/', ' ', $str);
        $str = preg_replace('/[^\pL\pN\s\-\_]+/u', '', $str);
        $str = trim($str);
        $str = preg_replace('/\s+/', '_', $str);
        if ($str === '') $str = 'Folder';
        if (mb_strlen($str) > $maxLen) $str = mb_substr($str, 0, $maxLen);
        return $str;
    }

    // aman dalam transaksi
    public function gen_kode_permintaan($tahun)
    {
        $tahun  = (int)$tahun;
        $prefix = "BPK-{$tahun}-";

        $row = $this->db_permintaan
            ->select("MAX(RIGHT(kode_permintaan, 4)) AS max_no", false)
            ->from('trx_permintaan')
            ->where('tahun', $tahun)
            ->like('kode_permintaan', $prefix, 'after')
            ->get()->row();

        $next = (int)($row->max_no ?? 0) + 1;
        return $prefix . str_pad((string)$next, 4, '0', STR_PAD_LEFT);
    }

    public function get_md_dokumen($ids = [])
    {
        if (empty($ids)) return [];
        $ids = array_values(array_unique(array_map('intval', (array)$ids)));

        return $this->db_permintaan
            ->from('md_dokumen')
            ->where_in('id_dokumen', $ids)
            ->where('is_active', 1)
            ->order_by('COALESCE(no_urut, id_dokumen)', 'ASC', false)
            ->get()->result_array();
    }

    public function get_ref_opd_by_skpd($ids = [])
    {
        if (empty($ids)) return [];
        $ids = array_values(array_unique(array_map('intval', (array)$ids)));

        return $this->db_permintaan
            ->from('ref_opd')
            ->where_in('id_skpd', $ids)
            ->where('is_active', 1)
            ->order_by('nama_opd', 'ASC')
            ->get()->result_array();
    }

    public function dashboard_per_dokumen($id_permintaan)
    {
        $rows = $this->db_permintaan->select("
                rd.id_req_doc,
                md.nama_dokumen,
                md.tipe_data,
                rd.folder_dokumen,
                COUNT(p.id_pemenuhan) AS total_opd,
                SUM(CASE WHEN p.status='TERPENUHI' THEN 1 ELSE 0 END) AS terpenuhi,
                SUM(CASE WHEN p.status IN ('DIREVISI','DITOLAK') THEN 1 ELSE 0 END) AS bermasalah
            ", false)
            ->from('trx_permintaan_dokumen rd')
            ->join('md_dokumen md', 'md.id_dokumen=rd.id_dokumen', 'inner')
            ->join('trx_pemenuhan p', 'p.id_req_doc=rd.id_req_doc AND p.id_permintaan=rd.id_permintaan', 'left')
            ->where('rd.id_permintaan', (int)$id_permintaan)
            ->group_by('rd.id_req_doc')
            ->order_by('rd.id_req_doc', 'ASC')
            ->get()->result_array();

        foreach ($rows as &$r) {
            $total = (int)$r['total_opd'];
            $done  = (int)$r['terpenuhi'];
            $r['progress_pct'] = $total ? round(($done / $total) * 100, 2) : 0;
        }
        unset($r);
        return $rows;
    }

    public function dashboard_per_opd($id_permintaan)
    {
        $rows = $this->db_permintaan->select("
                o.id_skpd, o.nama_opd, o.kode_opd,
                COUNT(p.id_pemenuhan) AS total_diminta,
                SUM(CASE WHEN p.status='TERPENUHI' THEN 1 ELSE 0 END) AS terpenuhi,
                SUM(CASE WHEN p.status IN ('DIREVISI','DITOLAK') THEN 1 ELSE 0 END) AS bermasalah
            ", false)
            ->from('trx_pemenuhan p')
            ->join('ref_opd o', 'o.id_skpd=p.id_skpd', 'left')
            ->where('p.id_permintaan', (int)$id_permintaan)
            ->group_by('p.id_skpd')
            ->order_by('o.nama_opd', 'ASC')
            ->get()->result_array();

        foreach ($rows as &$r) {
            $total = (int)$r['total_diminta'];
            $done  = (int)$r['terpenuhi'];
            $r['progress_pct'] = $total ? round(($done / $total) * 100, 2) : 0;
        }
        unset($r);
        return $rows;
    }
}
