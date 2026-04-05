<?php defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Tim_bpk_model extends CI_Model
{
    /** @var CI_DB_query_builder */
    protected $dbx;

    public function set_db($db)
    {
        $this->dbx = $db;
    }

    public function get_dokumen($id_dokumen)
    {
        return $this->dbx->get_where('md_dokumen', ['id_dokumen'=>(int)$id_dokumen], 1)->row_array();
    }

    /**
     * LEVEL 1:
     * Rekap per md_dokumen:
     * - total SKPD diminta (distinct pe.id_skpd)
     * - SKPD sudah upload (distinct pe.id_skpd yg punya file aktif)
     * - breakdown status (distinct per pe.id_skpd)
     */
    public function dt_list_dokumen($post)
    {
        $start  = (int)($post['start'] ?? 0);
        $length = (int)($post['length'] ?? 10);
        $draw   = (int)($post['draw'] ?? 1);
        $search = trim($post['search']['value'] ?? '');

        // derived table: pemenuhan yang punya file aktif
        $subHasFileSql = "SELECT DISTINCT id_pemenuhan FROM trx_pemenuhan_file WHERE is_active=1";

        // helper untuk base query biar konsisten
        $applyBase = function($searchValue) use ($subHasFileSql) {
            $this->dbx->from('md_dokumen d');
            $this->dbx->join('trx_permintaan_dokumen rd', 'rd.id_dokumen = d.id_dokumen', 'inner');
            $this->dbx->join('trx_pemenuhan pe', 'pe.id_req_doc = rd.id_req_doc', 'inner');

            // join derived table (IMPORTANT: escape FALSE)
            $this->dbx->join("($subHasFileSql) pf", 'pf.id_pemenuhan = pe.id_pemenuhan', 'left', false);

            if ($searchValue !== '') {
                $this->dbx->group_start()
                    ->like('d.nama_dokumen', $searchValue)
                    ->or_like('d.tipe_data', $searchValue)
                ->group_end();
            }
        };

        /* =========================================================
         * recordsFiltered (jumlah dokumen unik setelah search)
         * ========================================================= */
        $this->dbx->reset_query();
        $applyBase($search);

        $this->dbx->select('d.id_dokumen');
        $this->dbx->group_by('d.id_dokumen');
        $recordsFiltered = $this->dbx->get()->num_rows();

        /* =========================================================
         * data rows (paged)
         * ========================================================= */
        $this->dbx->reset_query();
        $applyBase($search);

        $this->dbx->select("
            d.id_dokumen AS dok_id,
            d.nama_dokumen,
            d.tipe_data,
            COUNT(DISTINCT pe.id_skpd) AS total_skpd,
            COUNT(DISTINCT CASE WHEN pf.id_pemenuhan IS NOT NULL THEN pe.id_skpd END) AS skpd_upload,
            COUNT(DISTINCT CASE WHEN pe.status='TERPENUHI' THEN pe.id_skpd END) AS st_terpenuhi,
            COUNT(DISTINCT CASE WHEN pe.status='PROSES' THEN pe.id_skpd END) AS st_proses,
            COUNT(DISTINCT CASE WHEN pe.status='DIREVISI' THEN pe.id_skpd END) AS st_direvisi,
            COUNT(DISTINCT CASE WHEN pe.status='DITOLAK' THEN pe.id_skpd END) AS st_ditolak,
            COUNT(DISTINCT CASE WHEN pe.status='BELUM' THEN pe.id_skpd END) AS st_belum
        ", false);

        $this->dbx->group_by('d.id_dokumen');

        // urutkan yg paling banyak upload dulu
        $this->dbx->order_by('skpd_upload', 'DESC');

        // paging
        $rows = $this->dbx->limit($length, $start)->get()->result_array();

        /* =========================================================
         * recordsTotal (jumlah dokumen unik tanpa search)
         * ========================================================= */
        $this->dbx->reset_query();
        $applyBase('');

        $this->dbx->select('d.id_dokumen');
        $this->dbx->group_by('d.id_dokumen');
        $recordsTotal = $this->dbx->get()->num_rows();

        /* =========================================================
         * format datatables
         * ========================================================= */
        $data = [];
        $no = $start;

        foreach ($rows as $r) {
            $no++;

            $total = (int)($r['total_skpd'] ?? 0);
            $upload= (int)($r['skpd_upload'] ?? 0);
            $pct   = ($total > 0) ? (int)round(($upload/$total)*100) : 0;

            $info = '
              <div class="d-flex flex-column">
                <div><b>'.$upload.'</b> / '.$total.' SKPD</div>
                <small class="text-muted">
                  Belum: '.(int)($r['st_belum'] ?? 0).' |
                  Proses: '.(int)($r['st_proses'] ?? 0).' |
                  Revisi: '.(int)($r['st_direvisi'] ?? 0).' |
                  Ditolak: '.(int)($r['st_ditolak'] ?? 0).' |
                  Terpenuhi: '.(int)($r['st_terpenuhi'] ?? 0).'
                </small>
                <div class="progress mt-1" style="height:8px;">
                  <div class="progress-bar" role="progressbar" style="width: '.$pct.'%"></div>
                </div>
              </div>
            ';

            // NOTE: pakai dok_id (bukan id_dokumen)
            $aksi = '<a class="btn btn-sm btn-primary" href="'.base_url('epermenperin/tim_bpk/detail/'.(int)$r['dok_id']).'">
                      <i class="fa fa-eye"></i> Detail
                    </a>';

            $data[] = [
                'no' => $no,
                'nama_dokumen' => htmlspecialchars((string)($r['nama_dokumen'] ?? '')),
                'info' => $info,
                'aksi' => $aksi,
            ];
        }

        return [
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ];
    }

    /**
     * LEVEL 2:
     * Detail per dokumen: tampil per SKPD (pemenuhan)
     * kolom file terbaru + flag susulan + link public url.
     */
    public function dt_list_detail_dokumen($id_dokumen, $post)
    {
        $id_dokumen = (int)$id_dokumen;

        $start  = (int)($post['start'] ?? 0);
        $length = (int)($post['length'] ?? 10);
        $draw   = (int)($post['draw'] ?? 1);
        $search = trim($post['search']['value'] ?? '');

        // subquery: latest file per id_pemenuhan
        $subLatest = "
            (SELECT f.*
             FROM trx_pemenuhan_file f
             JOIN (
                 SELECT id_pemenuhan, MAX(id_file) AS mx
                 FROM trx_pemenuhan_file
                 WHERE is_active=1
                 GROUP BY id_pemenuhan
             ) t ON t.id_pemenuhan=f.id_pemenuhan AND t.mx=f.id_file
            ) lf
        ";

        $this->dbx->from('trx_pemenuhan pe')
            ->join('trx_permintaan_dokumen rd', 'rd.id_req_doc = pe.id_req_doc', 'inner')
            ->join('md_dokumen d', 'd.id_dokumen = rd.id_dokumen', 'inner')
            ->join($subLatest, 'lf.id_pemenuhan = pe.id_pemenuhan', 'left')
            ->where('d.id_dokumen', $id_dokumen);

        if ($search !== '') {
            // search by id_skpd (angka) atau nama file
            $this->dbx->group_start()
                ->like('pe.id_skpd', $search)
                ->or_like('lf.original_name', $search)
                ->or_like('pe.status', $search)
                ->group_end();
        }

        $this->dbx->select("
            pe.id_pemenuhan,
            pe.id_skpd,
            pe.status,
            pe.last_submit_at,

            lf.id_file,
            lf.original_name,
            lf.ext,
            lf.size_bytes,
            lf.uploaded_at,
            lf.nc_public_url,
            lf.nc_path,
            lf.is_susulan
        ", false);

        $recordsFiltered = $this->dbx->count_all_results('', false);

        $rows = $this->dbx
            ->order_by('pe.last_submit_at', 'DESC')
            ->limit($length, $start)
            ->get()->result_array();

        // total tanpa search
        $recordsTotal = $this->dbx->from('trx_pemenuhan pe')
            ->join('trx_permintaan_dokumen rd', 'rd.id_req_doc = pe.id_req_doc', 'inner')
            ->where('rd.id_dokumen', $id_dokumen)
            ->count_all_results();

        $data = [];
        $no = $start;

        foreach ($rows as $r) {
            $no++;

            $st = strtoupper((string)$r['status']);
            $badge = '<span class="badge badge-secondary">'.$st.'</span>';
            if ($st === 'TERPENUHI') $badge = '<span class="badge badge-success">TERPENUHI</span>';
            if ($st === 'PROSES')    $badge = '<span class="badge badge-warning">PROSES</span>';
            if ($st === 'DIREVISI')  $badge = '<span class="badge badge-info">DIREVISI</span>';
            if ($st === 'DITOLAK')   $badge = '<span class="badge badge-danger">DITOLAK</span>';
            if ($st === 'BELUM')     $badge = '<span class="badge badge-secondary">BELUM</span>';

            $flag = ((int)($r['is_susulan'] ?? 0) === 1)
                ? '<span class="badge badge-danger">SUSULAN</span>'
                : '<span class="badge badge-light">UTAMA</span>';

            $fileName = $r['original_name'] ? htmlspecialchars($r['original_name']) : '<span class="text-muted">-</span>';
            $ext = $r['ext'] ? strtoupper(htmlspecialchars($r['ext'])) : '-';
            $size = $this->human_size((int)($r['size_bytes'] ?? 0));
            $uploaded = $r['uploaded_at'] ? htmlspecialchars($r['uploaded_at']) : '-';

            $btnOpen = '';
            if (!empty($r['nc_public_url'])) {
                $btnOpen = '<a class="btn btn-sm btn-primary" target="_blank" href="'.htmlspecialchars($r['nc_public_url']).'">
                              <i class="fa fa-eye"></i> Open
                           </a>';
            } elseif (!empty($r['nc_path'])) {
                // fallback (kalau kamu punya endpoint streaming sendiri, bisa arahkan ke sana)
                $btnOpen = '<button class="btn btn-sm btn-secondary" disabled title="Public URL belum ada">
                              <i class="fa fa-eye"></i> Open
                           </button>';
            } else {
                $btnOpen = '<button class="btn btn-sm btn-secondary" disabled>
                              <i class="fa fa-eye"></i> Open
                           </button>';
            }

            $btnFiles = '<button class="btn btn-sm btn-light btnFiles" data-id="'.$r['id_pemenuhan'].'">
                           <i class="fa fa-folder-open"></i> Files
                         </button>';

            $data[] = [
                'no' => $no,
                'id_skpd' => (int)$r['id_skpd'],
                'nm_skpd' => '', // diisi controller via map core
                'nama_file' => $fileName,
                'ext' => $ext,
                'ukuran' => $size,
                'uploaded' => $uploaded,
                'flag' => $flag,
                'status' => $badge,
                'aksi' => $btnOpen.' '.$btnFiles,
            ];
        }

        return [
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ];
    }

    public function get_files_by_pemenuhan($id_pemenuhan)
    {
        $rows = $this->dbx->select('id_file, original_name, ext, size_bytes, uploaded_at, nc_path, nc_public_url, is_susulan')
            ->from('trx_pemenuhan_file')
            ->where('id_pemenuhan', (int)$id_pemenuhan)
            ->where('is_active', 1)
            ->order_by('id_file', 'DESC')
            ->get()->result_array();

        foreach ($rows as &$r) {
            $r['size_human'] = $this->human_size((int)($r['size_bytes'] ?? 0));
        }
        return $rows;
    }

    private function human_size($bytes)
    {
        if ($bytes <= 0) return '0 B';
        $units = ['B','KB','MB','GB','TB'];
        $i = (int)floor(log($bytes, 1024));
        $i = min($i, count($units)-1);
        $val = $bytes / pow(1024, $i);
        return round($val, 2).' '.$units[$i];
    }
}
