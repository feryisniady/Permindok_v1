<?php defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Rekap_matriks_model extends CI_Model
{
    /** @var CI_DB_query_builder */
    protected $dbx;

    public function set_db($db)
    {
        $this->dbx = $db;
    }

    public function get_years_available()
    {
        $rows = $this->dbx->select('DISTINCT tahun', false)
            ->from('trx_permintaan')
            ->where('tahun IS NOT NULL', null, false)
            ->order_by('tahun', 'DESC')
            ->get()->result_array();

        $years = [];
        foreach ($rows as $r) {
            $y = (int)($r['tahun'] ?? 0);
            if ($y > 0) $years[] = $y;
        }

        $cur = (int)date('Y');
        if (!in_array($cur, $years, true)) $years[] = $cur;

        rsort($years);
        return array_values(array_unique($years));
    }

    public function get_summary($tahun)
    {
        $tahun = (int)$tahun;

        $sub_done = "
            SELECT DISTINCT pf.id_pemenuhan
            FROM trx_pemenuhan_file pf
            WHERE pf.is_active=1
        ";

        $row = $this->dbx->select("
                COUNT(pe.id_pemenuhan) AS total_diminta,
                SUM(CASE WHEN done.id_pemenuhan IS NOT NULL THEN 1 ELSE 0 END) AS uploaded,
                SUM(CASE WHEN done.id_pemenuhan IS NULL THEN 1 ELSE 0 END) AS belum_upload
            ", false)
            ->from('trx_pemenuhan pe')
            ->join('trx_permintaan p', 'p.id_permintaan=pe.id_permintaan', 'inner')
            ->join("($sub_done) done", 'done.id_pemenuhan=pe.id_pemenuhan', 'left', false)
            ->where('p.tahun', $tahun)
            // ->where_in('p.status', ['BERJALAN','SELESAI'])
            ->get()->row_array();

        $total = (int)($row['total_diminta'] ?? 0);
        $up    = (int)($row['uploaded'] ?? 0);
        $blm   = (int)($row['belum_upload'] ?? 0);

        $pct_up  = ($total > 0) ? round(($up / $total) * 100, 2) : 0;
        $pct_blm = ($total > 0) ? round(($blm / $total) * 100, 2) : 0;

        return [
            'tahun' => $tahun,
            'total_dokumen' => $total,
            'uploaded' => $up,
            'belum_upload' => $blm,
            'pct_upload' => $pct_up,
            'pct_belum_upload' => $pct_blm,
        ];
    }

    /**
     * DT Rekap per SKPD (tahun)
     * total_diminta  = COUNT(trx_pemenuhan)
     * terpenuhi      = COUNT(pemenuhan yang punya minimal 1 file aktif)
     */
    public function dt_rekap_origina($post)
    {
        $start  = (int)($post['start'] ?? 0);
        $length = (int)($post['length'] ?? 10);
        $draw   = (int)($post['draw'] ?? 1);
        $search = trim($post['search']['value'] ?? '');
        $tahun  = (int)($post['tahun'] ?? date('Y'));

        $sub_done = "
            SELECT DISTINCT pf.id_pemenuhan
            FROM trx_pemenuhan_file pf
            WHERE pf.is_active=1
        ";

        /* 1) recordsFiltered */
        $this->dbx->reset_query();
        $this->dbx->from('trx_pemenuhan pe');
        $this->dbx->join('trx_permintaan p', 'p.id_permintaan=pe.id_permintaan', 'inner');
        $this->dbx->where('p.tahun', $tahun);
        // $this->dbx->where_in('p.status', ['BERJALAN','SELESAI']);
        if ($search !== '') $this->dbx->like('pe.id_skpd', $search);
        $this->dbx->select('COUNT(DISTINCT pe.id_skpd) AS cnt', false);
        $recordsFiltered = (int)($this->dbx->get()->row()->cnt ?? 0);

        /* 2) data rows */
        $this->dbx->reset_query();
        $this->dbx->from('trx_pemenuhan pe');
        $this->dbx->join('trx_permintaan p', 'p.id_permintaan=pe.id_permintaan', 'inner');
        $this->dbx->join("($sub_done) done", 'done.id_pemenuhan=pe.id_pemenuhan', 'left', false);
        $this->dbx->where('p.tahun', $tahun);
        // $this->dbx->where_in('p.status', ['BERJALAN','SELESAI']);
        if ($search !== '') $this->dbx->like('pe.id_skpd', $search);

        $this->dbx->select("
            pe.id_skpd,
            COUNT(pe.id_pemenuhan) AS total_diminta,
            SUM(CASE WHEN done.id_pemenuhan IS NOT NULL THEN 1 ELSE 0 END) AS dok_terpenuhi
        ", false);

        $this->dbx->group_by('pe.id_skpd');

        // urut progress tertinggi
        $this->dbx->order_by('(SUM(CASE WHEN done.id_pemenuhan IS NOT NULL THEN 1 ELSE 0 END) / COUNT(pe.id_pemenuhan))', 'DESC', false);

        $rows = $this->dbx->limit($length, $start)->get()->result_array();

        /* 3) recordsTotal */
        $this->dbx->reset_query();
        $this->dbx->from('trx_pemenuhan pe');
        $this->dbx->join('trx_permintaan p', 'p.id_permintaan=pe.id_permintaan', 'inner');
        $this->dbx->where('p.tahun', $tahun);
        // $this->dbx->where_in('p.status', ['BERJALAN','SELESAI']);
        $this->dbx->select('COUNT(DISTINCT pe.id_skpd) AS cnt', false);
        $recordsTotal = (int)($this->dbx->get()->row()->cnt ?? 0);

        /* 4) format */
        $data = [];
        $no = $start;

        foreach ($rows as $r) {
            $no++;
            $total = (int)($r['total_diminta'] ?? 0);
            $done  = (int)($r['dok_terpenuhi'] ?? 0);
            $sisa  = max(0, $total - $done);
            $pct   = ($total > 0) ? round(($done / $total) * 100, 2) : 0;

            $badgePct = '<span class="badge badge-success" style="padding:8px 14px;border-radius:999px;">'.$pct.' %</span>';
            if ($pct < 90) $badgePct = '<span class="badge badge-warning" style="padding:8px 14px;border-radius:999px;">'.$pct.' %</span>';
            if ($pct < 70) $badgePct = '<span class="badge badge-danger" style="padding:8px 14px;border-radius:999px;">'.$pct.' %</span>';

            $btnSisa = '<span class="badge badge-success" style="padding:8px 14px;border-radius:999px;">Selesai</span>';
            if ($sisa > 0) {
                $btnSisa = '<button class="btn btn-sm btn-primary btnSisa" data-id="'.$r['id_skpd'].'">
                              Klik disini <span class="badge badge-danger ml-1">'.$sisa.'</span>
                            </button>';
            }

            $data[] = [
                'no' => $no,
                'id_skpd' => (int)$r['id_skpd'],
                'nm_skpd' => '-', // diisi controller
                'total_diminta' => $total,
                'dok_terpenuhi' => $done,
                'sisa' => $btnSisa,
                'progress' => $badgePct,
            ];
        }

        return [
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ];
    }

    public function dt_rekap($post)
    {
        $db_core = $this->db->database; 

        $config = [
            'database' => $this->dbx,
            'table' => 'trx_pemenuhan pe',
            'select' => "
                pe.id_skpd,
                s.nm_skpd,
                COUNT(pe.id_pemenuhan) AS total_diminta,
                SUM(CASE WHEN done.id_pemenuhan IS NOT NULL THEN 1 ELSE 0 END) AS dok_terpenuhi,
                /* Kita buat alias untuk memudahkan sorting */
                (SUM(CASE WHEN done.id_pemenuhan IS NOT NULL THEN 1 ELSE 0 END) / COUNT(pe.id_pemenuhan)) as persentase
            ",
            'join' => [
                ['table' => 'trx_permintaan p', 'on' => 'p.id_permintaan = pe.id_permintaan', 'type' => 'inner'],
                [
                    'table' => "(SELECT DISTINCT id_pemenuhan FROM trx_pemenuhan_file WHERE is_active = 1) done", 
                    'on' => 'done.id_pemenuhan = pe.id_pemenuhan', 
                    'type' => 'left'
                ],
                ['table' => "{$db_core}.skpd s", 'on' => 's.id_skpd = pe.id_skpd', 'type' => 'left']
            ],
            'where' => [
                'p.tahun' => (int)($post['tahun'] ?? date('Y'))
            ],
            'group_by' => 'pe.id_skpd',
            'column_order' => [null, 's.nm_skpd', 'total_diminta', 'dok_terpenuhi', null, 'persentase'],
            'column_search' => ['s.nm_skpd', 'pe.id_skpd'],
            /* DEFAULT ORDER: Berdasarkan rumus persentase tertinggi */
            'order' => ['persentase' => 'DESC'] 
        ];

        $this->datatables_custom->initialize($config);
        
        return [
            'draw' => (int)($post['draw'] ?? 1),
            'recordsTotal' => $this->datatables_custom->count_all(),
            'recordsFiltered' => $this->datatables_custom->count_filtered(),
            'data' => $this->datatables_custom->get_data(),
        ];
    }

    /**
     * Detail dokumen yg belum terpenuhi (belum punya file aktif) untuk SKPD tertentu
     */
    /*public function get_detail_sisa($id_skpd)
    {
        $id_skpd = (int)$id_skpd;

        $sub_done = "
            SELECT DISTINCT pf.id_pemenuhan
            FROM trx_pemenuhan_file pf
            WHERE pf.is_active=1
        ";

        return $this->dbx->select('
                pe.id_pemenuhan,
                p.kode_permintaan,
                p.judul,
                p.tahun,
                p.tgl_deadline,
                d.nama_dokumen,
                d.tipe_data,
                pe.status,
                pe.last_submit_at
            ')
            ->from('trx_pemenuhan pe')
            ->join('trx_permintaan p', 'p.id_permintaan=pe.id_permintaan', 'inner')
            ->join('trx_permintaan_dokumen rd', 'rd.id_req_doc=pe.id_req_doc', 'inner')
            ->join('md_dokumen d', 'd.id_dokumen=rd.id_dokumen', 'inner')
            ->join("($sub_done) done", 'done.id_pemenuhan=pe.id_pemenuhan', 'left', false)
            ->where('pe.id_skpd', $id_skpd)
            // ->where_in('p.status', ['BERJALAN','SELESAI'])
            ->where('done.id_pemenuhan IS NULL', null, false)
            ->order_by('p.tgl_deadline', 'ASC')
            ->get()->result_array();
    }*/

    public function dt_detail_sisa($post)
    {
        $id_skpd = (int)($post['id_skpd'] ?? 0);
        $sub_done = "(SELECT DISTINCT id_pemenuhan FROM trx_pemenuhan_file WHERE is_active = 1) done";

        $config = [
        'database' => $this->dbx, // Gunakan koneksi DB epermenperin
        'table' => 'trx_pemenuhan pe',
        'select' => 'p.kode_permintaan, p.tahun, p.tgl_deadline, d.nama_dokumen, d.tipe_data, pe.status',
        'join' => [
            ['table' => 'trx_permintaan p', 'on' => 'p.id_permintaan = pe.id_permintaan'],
            ['table' => 'trx_permintaan_dokumen rd', 'on' => 'rd.id_req_doc = pe.id_req_doc'],
            ['table' => 'md_dokumen d', 'on' => 'd.id_dokumen = rd.id_dokumen'],
            ['table' => $sub_done, 'on' => 'done.id_pemenuhan = pe.id_pemenuhan', 'type' => 'left']
        ],
        'where' => 
        [
            'pe.id_skpd' => $id_skpd,
                'done.id_pemenuhan' => NULL // Hanya ambil yang belum punya file (Sisa)
            ],
            'column_order' => [null, 'p.kode_permintaan', 'p.tahun', 'p.tgl_deadline', 'd.nama_dokumen', 'd.tipe_data', 'pe.status'],
            'column_search' => ['p.kode_permintaan', 'd.nama_dokumen', 'p.tahun'],
            'order' => ['p.tgl_deadline' => 'ASC']
        ];

        $this->datatables_custom->initialize($config);
        return [
            'draw' => (int)($post['draw'] ?? 1),
            'recordsTotal' => $this->datatables_custom->count_all(),
            'recordsFiltered' => $this->datatables_custom->count_filtered(),
            'data' => $this->datatables_custom->get_data(),
        ];
    }

    /**
     * DT Monitoring Upload (tanpa filter days, fixed <= 5 hari)
     */
    public function dt_monitoring($post)
    {
        $start  = (int)($post['start'] ?? 0);
        $length = (int)($post['length'] ?? 10);
        $draw   = (int)($post['draw'] ?? 1);
        $search = trim($post['search']['value'] ?? '');
        $tahun  = (int)($post['tahun'] ?? date('Y'));

        $days = 5;

        /* 1) recordsFiltered */
        $this->dbx->reset_query();
        $this->dbx->from('trx_pemenuhan_file pf');
        $this->dbx->join('trx_pemenuhan pe', 'pe.id_pemenuhan=pf.id_pemenuhan', 'inner');
        $this->dbx->join('trx_permintaan p', 'p.id_permintaan=pe.id_permintaan', 'inner');
        $this->dbx->where('pf.is_active', 1);
        $this->dbx->where('p.tahun', $tahun);
        // $this->dbx->where_in('p.status', ['BERJALAN','SELESAI']);
        if ($search !== '') $this->dbx->like('pe.id_skpd', $search);
        $this->dbx->select('COUNT(DISTINCT pe.id_skpd) AS cnt', false);
        $recordsFiltered = (int)($this->dbx->get()->row()->cnt ?? 0);

        /* 2) data rows */
        $this->dbx->reset_query();
        $this->dbx->select("
            pe.id_skpd,
            MAX(pf.uploaded_at) AS last_upload,
            SUM(CASE WHEN pf.uploaded_at >= (NOW() - INTERVAL {$days} DAY) THEN 1 ELSE 0 END) AS upload_le_days
        ", false);
        $this->dbx->from('trx_pemenuhan_file pf');
        $this->dbx->join('trx_pemenuhan pe', 'pe.id_pemenuhan=pf.id_pemenuhan', 'inner');
        $this->dbx->join('trx_permintaan p', 'p.id_permintaan=pe.id_permintaan', 'inner');
        $this->dbx->where('pf.is_active', 1);
        $this->dbx->where('p.tahun', $tahun);
        // $this->dbx->where_in('p.status', ['BERJALAN','SELESAI']);
        if ($search !== '') $this->dbx->like('pe.id_skpd', $search);

        $this->dbx->group_by('pe.id_skpd');
        $this->dbx->order_by('last_upload', 'DESC');
        $rows = $this->dbx->limit($length, $start)->get()->result_array();

        /* 3) recordsTotal */
        $this->dbx->reset_query();
        $this->dbx->from('trx_pemenuhan_file pf');
        $this->dbx->join('trx_pemenuhan pe', 'pe.id_pemenuhan=pf.id_pemenuhan', 'inner');
        $this->dbx->join('trx_permintaan p', 'p.id_permintaan=pe.id_permintaan', 'inner');
        $this->dbx->where('pf.is_active', 1);
        $this->dbx->where('p.tahun', $tahun);
        // $this->dbx->where_in('p.status', ['BERJALAN','SELESAI']);
        $this->dbx->select('COUNT(DISTINCT pe.id_skpd) AS cnt', false);
        $recordsTotal = (int)($this->dbx->get()->row()->cnt ?? 0);

        /* 4) format */
        $data = [];
        $no = $start;

        foreach ($rows as $r) {
            $no++;

            $last = $r['last_upload'] ?? null;
            $lastStr = $last ? date('Y-m-d H:i', strtotime($last)) : '-';

            $selisih = '-';
            if ($last) {
                $diffSec = time() - strtotime($last);
                $diffDay = (int)floor($diffSec / 86400);
                $diffHr  = (int)floor(($diffSec % 86400) / 3600);
                $selisih = $diffDay.' hari '.$diffHr.' jam';
            }

            $flag = (int)($r['upload_le_days'] ?? 0);
            $flagBadge = '<span class="badge badge-info" style="padding:8px 14px;border-radius:999px;">'.$flag.'</span>';

            $status = '<span class="badge badge-success" style="padding:8px 14px;border-radius:999px;">Aktif</span>';
            if (!$last) $status = '<span class="badge badge-danger" style="padding:8px 14px;border-radius:999px;">Belum Ada Upload</span>';

            $data[] = [
                'no' => $no,
                'id_skpd' => (int)$r['id_skpd'],
                'nm_skpd' => '-', // diisi controller
                'last_upload' => $lastStr,
                // 'selisih' => $selisih,
                'upload_le_days' => $flagBadge,
                'status' => $status,
            ];
        }

        return [
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ];
    }
}