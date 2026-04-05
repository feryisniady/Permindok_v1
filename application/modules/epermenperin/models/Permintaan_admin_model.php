<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Permintaan_admin_model extends CI_Model
{
    protected $dbx;

    public function set_db($db) { $this->dbx = $db; }

    public function get_permintaan_header($id_permintaan)
    {
        return $this->dbx->get_where('trx_permintaan', ['id_permintaan'=>(int)$id_permintaan])->row_array();
    }

    public function dt_list_permintaan_all($post)
    {
        $start  = (int)($post['start'] ?? 0);
        $length = (int)($post['length'] ?? 10);
        $draw   = (int)($post['draw'] ?? 1);
        $search = trim($post['search']['value'] ?? '');

        $this->dbx->from('trx_permintaan p');

        if ($search !== '') {
            $this->dbx->group_start()
                ->like('p.tahun', $search)
                ->or_like('p.keterangan', $search) // kalau ada
                ->group_end();
        }

        $recordsFiltered = $this->dbx->count_all_results('', false);

        // list permintaan + agregasi target OPD
        $rows = $this->dbx->select("
                p.id_permintaan, p.tahun, p.tgl_deadline, p.status,
                (SELECT COUNT(*) FROM trx_permintaan_opd po WHERE po.id_permintaan=p.id_permintaan) AS jml_opd,
                (SELECT COUNT(*) FROM trx_pemenuhan pe WHERE pe.id_permintaan=p.id_permintaan) AS total_doc,
                (SELECT COUNT(*) FROM trx_pemenuhan pe WHERE pe.id_permintaan=p.id_permintaan AND pe.status='TERPENUHI') AS terpenuhi
            ", false)
            ->order_by('p.id_permintaan', 'DESC')
            ->limit($length, $start)
            ->get()->result_array();

        $recordsTotal = $this->dbx->count_all('trx_permintaan');

        $data = [];
        $no = $start;

        foreach ($rows as $r) {
            $no++;

            $total = (int)$r['total_doc'];
            $ok    = (int)$r['terpenuhi'];
            $pct   = ($total>0) ? (int)round(($ok/$total)*100) : 0;

            $badge = '<span class="badge badge-secondary">'.htmlspecialchars($r['status']).'</span>';
            if ($r['status'] === 'BERJALAN') $badge = '<span class="badge badge-warning">BERJALAN</span>';
            if ($r['status'] === 'SELESAI')  $badge = '<span class="badge badge-success">SELESAI</span>';

            $progress = '<b>'.$pct.'%</b> <small class="text-muted">('.$ok.'/'.$total.')</small>';

            $aksi = '<a class="btn btn-sm btn-primary" href="'.base_url('epermenperin/permintaan_admin/detail/'.$r['id_permintaan']).'">
                        <i class="fa fa-eye"></i> Detail
                     </a>';

            $data[] = [
                'no'          => $no,
                'tahun'       => htmlspecialchars((string)$r['tahun']),
                'tgl_deadline' => htmlspecialchars((string)$r['tgl_deadline']),
                'status'      => $badge,
                'jml_opd'     => (int)$r['jml_opd'],
                'progress'    => $progress,
                'aksi'        => $aksi,
            ];
        }

        return [
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data
        ];
    }

    public function list_opd_target($id_permintaan)
    {
        // progress per OPD (ringkas)
        $rows = $this->dbx->select("
                po.id_skpd,
                (SELECT COUNT(*) FROM trx_pemenuhan pe WHERE pe.id_permintaan=po.id_permintaan AND pe.id_skpd=po.id_skpd) AS total,
                (SELECT COUNT(*) FROM trx_pemenuhan pe WHERE pe.id_permintaan=po.id_permintaan AND pe.id_skpd=po.id_skpd AND pe.status='TERPENUHI') AS terpenuhi,
                (SELECT COUNT(*) FROM trx_pemenuhan pe WHERE pe.id_permintaan=po.id_permintaan AND pe.id_skpd=po.id_skpd AND pe.status='PROSES') AS proses,
                (SELECT COUNT(*) FROM trx_pemenuhan pe WHERE pe.id_permintaan=po.id_permintaan AND pe.id_skpd=po.id_skpd AND pe.status='DIREVISI') AS direvisi,
                (SELECT COUNT(*) FROM trx_pemenuhan pe WHERE pe.id_permintaan=po.id_permintaan AND pe.id_skpd=po.id_skpd AND pe.status='DITOLAK') AS ditolak
            ", false)
            ->from('trx_permintaan_opd po')
            ->where('po.id_permintaan', (int)$id_permintaan)
            ->order_by('po.id_skpd', 'ASC')
            ->get()->result_array();

        foreach ($rows as &$r) {
            $total = (int)$r['total'];
            $ok = (int)$r['terpenuhi'];
            $pct = ($total>0) ? (int)round(($ok/$total)*100) : 0;

            $r['pct'] = $pct;
        }
        unset($r);

        return $rows;
    }
}
