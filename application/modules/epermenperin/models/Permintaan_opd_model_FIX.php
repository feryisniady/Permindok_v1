<?php defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Permintaan_opd_model extends CI_Model
{
    /** @var CI_DB_query_builder */
    protected $dbx;

    public function set_db($db)
    {
        $this->dbx = $db;
    }

    /* =========================================================
     *  LIST PERMINTAAN (SISI OPD)
     *  Source: trx_permintaan_opd + trx_permintaan
     * ========================================================= */

    public function dt_list_permintaan_opd($id_skpd, $post)
    {
        $id_skpd = (int)$id_skpd;

        $start  = (int)($post['start'] ?? 0);
        $length = (int)($post['length'] ?? 10);
        $draw   = (int)($post['draw'] ?? 1);
        $search = trim($post['search']['value'] ?? '');

        // --- Base query (filtered)
        $this->dbx->from('trx_permintaan_opd po')
        ->join('trx_permintaan p', 'p.id_permintaan = po.id_permintaan', 'inner')
        ->where('po.id_skpd', $id_skpd);

        if ($search !== '') {
            $this->dbx->group_start()
            ->like('p.kode_permintaan', $search)
            ->or_like('p.judul', $search)
            ->or_like('p.tahun', $search)
            ->or_like('p.status', $search)
            ->group_end();
        }

        // recordsFiltered
        $recordsFiltered = $this->dbx->count_all_results('', false);

        // data rows
        $rows = $this->dbx->select('
            p.id_permintaan,
            p.kode_permintaan,
            p.judul,
            p.tahun,
            p.tgl_deadline,
            p.status
            ')
        ->order_by('p.id_permintaan', 'DESC')
        ->limit($length, $start)
        ->get()
        ->result_array();

        // recordsTotal (tanpa search)
        $recordsTotal = $this->dbx->from('trx_permintaan_opd po')
        ->join('trx_permintaan p', 'p.id_permintaan = po.id_permintaan', 'inner')
        ->where('po.id_skpd', $id_skpd)
        ->count_all_results();

        // format for DataTables
        $data = [];
        $no = $start;

        foreach ($rows as $r) {
            $no++;

            $progress_html = $this->get_progress_ringkas((int)$r['id_permintaan'], $id_skpd);

            $st = strtoupper((string)$r['status']);
            $badge = '<span class="badge badge-secondary">'.htmlspecialchars($st).'</span>';
            if ($st === 'BERJALAN') $badge = '<span class="badge badge-warning">BERJALAN</span>';
            if ($st === 'SELESAI')  $badge = '<span class="badge badge-success">SELESAI</span>';
            if ($st === 'DRAFT')    $badge = '<span class="badge badge-light">DRAFT</span>';

            $deadline = $r['tgl_deadline'] ? date('Y-m-d', strtotime($r['tgl_deadline'])) : '-';

            // sesuaikan URL detail kamu (kalau route kamu "epermenperin/permintaan_opd/detail/{id}")
            $btn = '<a class="btn btn-sm btn-primary" href="'.base_url('epermenperin/permintaan_opd/detail/'.(int)$r['id_permintaan']).'">
            <i class="fa fa-eye"></i> Detail
            </a>';

            $data[] = [
                'no'       => $no,
                'judul'    => htmlspecialchars((string)$r['judul']),
                'tahun'    => htmlspecialchars((string)$r['tahun']),
                'deadline' => htmlspecialchars((string)$deadline),
                'status'   => $badge,
                'progress' => $progress_html,
                'aksi'     => $btn,
            ];
        }

        return [
            'draw'            => $draw,
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data
        ];
    }

    private function get_progress_ringkas($id_permintaan, $id_skpd)
    {
        $id_permintaan = (int)$id_permintaan;
        $id_skpd       = (int)$id_skpd;

        $q = $this->dbx->select("
            COUNT(*) AS total,
            SUM(CASE WHEN status='TERPENUHI' THEN 1 ELSE 0 END) AS terpenuhi,
            SUM(CASE WHEN status='PROSES' THEN 1 ELSE 0 END) AS proses,
            SUM(CASE WHEN status='DIREVISI' THEN 1 ELSE 0 END) AS direvisi,
            SUM(CASE WHEN status='DITOLAK' THEN 1 ELSE 0 END) AS ditolak,
            SUM(CASE WHEN status='BELUM' THEN 1 ELSE 0 END) AS belum
            ", false)
        ->from('trx_pemenuhan')
        ->where('id_permintaan', $id_permintaan)
        ->where('id_skpd', $id_skpd)
        ->get()
        ->row_array();

        $total = (int)($q['total'] ?? 0);
        if ($total <= 0) {
            return '<span class="text-muted">0</span>';
        }

        $terpenuhi = (int)($q['terpenuhi'] ?? 0);
        $proses    = (int)($q['proses'] ?? 0);
        $direvisi  = (int)($q['direvisi'] ?? 0);
        $ditolak   = (int)($q['ditolak'] ?? 0);
        $belum     = (int)($q['belum'] ?? 0);

        $pct = (int) round(($terpenuhi / $total) * 100);

        return '
        <div class="d-flex flex-column">
        <div><b>'.$pct.'%</b> ('.$terpenuhi.'/'.$total.')</div>
        <small class="text-muted">
        Belum: '.$belum.' | Proses: '.$proses.' | Revisi: '.$direvisi.' | Ditolak: '.$ditolak.'
        </small>
        </div>
        ';
    }

    public function get_header_for_opd($id_permintaan, $id_skpd)
    {
        // trx_permintaan tidak punya id_skpd -> cek via trx_permintaan_opd
        return $this->dbx->select('p.id_permintaan, p.kode_permintaan, p.judul, p.tahun, p.tgl_deadline, p.status, p.nc_root_folder, p.created_at')
        ->from('trx_permintaan p')
        ->join('trx_permintaan_opd po', 'po.id_permintaan = p.id_permintaan', 'inner')
        ->where('p.id_permintaan', (int)$id_permintaan)
        ->where('po.id_skpd', (int)$id_skpd)
        ->limit(1)->get()->row_array();
    }

    public function dt_list_pemenuhan($id_permintaan, $id_skpd, $post)
    {
        $start = (int)($post['start'] ?? 0);
        $length= (int)($post['length'] ?? 10);
        $draw  = (int)($post['draw'] ?? 1);
        $search= trim($post['search']['value'] ?? '');

        $this->dbx->from('trx_pemenuhan pe')
        ->join('trx_permintaan_dokumen rd', 'rd.id_req_doc = pe.id_req_doc', 'inner')
        ->join('md_dokumen d', 'd.id_dokumen = rd.id_dokumen', 'inner')
        ->where('pe.id_permintaan', (int)$id_permintaan)
        ->where('pe.id_skpd', (int)$id_skpd);

        if ($search !== '') {
            $this->dbx->group_start()
            ->like('d.nama_dokumen', $search)
            ->or_like('pe.status', $search)
            ->group_end();
        }

        $recordsFiltered = $this->dbx->count_all_results('', false);

        $rows = $this->dbx->select('pe.id_pemenuhan, d.nama_dokumen, pe.status, pe.last_submit_at')
        ->order_by('pe.id_pemenuhan', 'ASC')
        ->limit($length, $start)
        ->get()->result_array();

        $recordsTotal = $this->dbx->from('trx_pemenuhan')
        ->where('id_permintaan', (int)$id_permintaan)
        ->where('id_skpd', (int)$id_skpd)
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

            $btnUpload = '';
            if (cek_akses('tambah')) {
                $btnUpload = '<button class="btn btn-sm btn-primary btnUpload" data-id="'.$r['id_pemenuhan'].'">
                <i class="fa fa-upload"></i> Upload
                </button>';
            }

            $btnFiles = '<button class="btn btn-sm btn-light btnFiles" data-id="'.$r['id_pemenuhan'].'">
            <i class="fa fa-file"></i> Files
            </button>';

            $data[] = [
                'no' => $no,
                'nama_dokumen' => htmlspecialchars($r['nama_dokumen']),
                'status' => $badge,
                'last_submit_at' => htmlspecialchars((string)$r['last_submit_at']),
                'aksi' => $btnUpload.' '.$btnFiles
            ];
        }

        return [
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ];
    }


    public function get_pemenuhan_owned($id_pemenuhan, $id_skpd)
    {
        return $this->dbx->get_where('trx_pemenuhan', [
            'id_pemenuhan' => (int)$id_pemenuhan,
            'id_skpd'      => (int)$id_skpd
        ])->row_array();
    }

    public function insert_pemenuhan_file($data)
    {
        return $this->dbx->insert('trx_pemenuhan_file', $data);
    }

    public function touch_pemenuhan_after_upload($id_pemenuhan, $user_id)
    {
        $this->dbx->set('last_submit_at', date('Y-m-d H:i:s'));
        $this->dbx->set('verified_by', null);
        $this->dbx->set('verified_at', null);
        $this->dbx->set('status', 'PROSES');
        $this->dbx->where('id_pemenuhan', (int)$id_pemenuhan);
        $this->dbx->update('trx_pemenuhan');
    }

    public function get_files($id_pemenuhan)
    {
        $rows = $this->dbx->select('id_file, original_name, stored_name, ext, size_bytes, uploaded_at, nc_path, nc_public_url')
        ->from('trx_pemenuhan_file')
        ->where('id_pemenuhan', (int)$id_pemenuhan)
        ->where('is_active', 1)
        ->order_by('id_file', 'DESC')
        ->get()->result_array();

        // size human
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
