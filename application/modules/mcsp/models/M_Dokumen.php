<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_Dokumen extends CI_Model
{
    protected $db_mcsp;
    protected $db_main;
    
    public function set_db($db_mcsp, $db_main = null)
    {
        $this->db_mcsp = $db_mcsp;
        $this->db_main = $db_main;
    }

    /** Ambil dokumen pendukung berdasarkan id_penilaian */
    public function get_dokumen_by_penilaian($id_penilaian, $id_opd)
    {
        $this->db_mcsp->select("
            d.id_dokumen, d.nama_dokumen, d.deskripsi, 
            u.id_upload, u.nama_file, u.path_file, u.status, u.catatan
            ");
        $this->db_mcsp->from('mcsp_dokumen d');
        $this->db_mcsp->join('mcsp_upload u', 'u.id_dokumen = d.id_dokumen AND u.id_opd = ' . (int)$id_opd, 'LEFT');
        $this->db_mcsp->where('d.id_penilaian', $id_penilaian);
        $this->db_mcsp->order_by('d.urutan', 'ASC');
        return $this->db_mcsp->get()->result_array();
    }

    /** Simpan data upload file */
    public function simpan_upload($id_dokumen, $id_opd, $fileData)
    {
        // Jika sebelumnya sudah upload, update
        $cek = $this->db_mcsp->get_where('mcsp_upload', [
            'id_dokumen' => $id_dokumen,
            'id_opd' => $id_opd
        ])->row_array();

        if ($cek) {
            $this->db_mcsp->where('id_upload', $cek['id_upload']);
            return $this->db_mcsp->update('mcsp_upload', $fileData);
        } else {
            $data = array_merge($fileData, [
                'id_dokumen' => $id_dokumen,
                'id_opd' => $id_opd
            ]);
            return $this->db_mcsp->insert('mcsp_upload', $data);
        }
    }
}
