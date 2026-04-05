<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Spm_model extends CI_Model {

	// Ambil SPM berdasarkan session
	public function get_spm()
	{
		$login 		= $this->session->userdata('login_session');
		$id_skpd 	= $login['id_skpd'];
		$role    	= strtolower($login['role']);
		
		$this->db->select('a.*, s.nm_skpd');
		$this->db->from('spm a');
		$this->db->join('skpd s', 'a.id_skpd = s.id_skpd', 'left');

		if ($role !== 'superadmin' && $role !== 'admin verifikasi') {
			$this->db->where('a.id_skpd', $id_skpd);
		}

		$this->db->order_by('a.id_spm', 'ASC');
		return $this->db->get()->result_array();
	}

	public function insert($data)
	{
		return $this->db->insert('spm', $data);
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('spm', ['id_spm' => $id])->row();
	}

	public function update($id, $data)
	{
		return $this->db->update('spm', $data, ['id_spm' => $id]);
	}

	public function delete($id)
	{
		return $this->db->delete('spm', ['id_spm' => $id]);
	}

	public function get_spm_by_id($id)
	{
		$this->db->select('a.*, s.*');
		$this->db->from('spm a');
		$this->db->join('skpd s', 's.id_skpd = a.id_skpd');
		$this->db->where('a.id_spm', $id);
		return $this->db->get()->row_array();
	}

	public function rekap_matriks()
	{
		$this->db->select('skpd.nm_skpd, 
			COUNT(spm.id_spm) AS total,
			SUM(spm.status = "draft") AS draft,
			SUM(spm.status = "ditolak") AS ditolak,
			SUM(spm.status = "diajukan_ulang") AS perbaikan,
			SUM(spm.status = "valid") AS valid');
		$this->db->from('spm');
		$this->db->join('skpd', 'spm.id_skpd = skpd.id_skpd');
		$this->db->group_by('spm.id_skpd');

		return $this->db->get()->result_array();
	}


	public function rekap_beranda()
	{
		$this->db->select(' 
			COUNT(spm.id_spm) AS total,
			SUM(spm.status = "draft") AS draft,
			SUM(spm.status = "ditolak") AS ditolak,
			SUM(spm.status = "diajukan_ulang") AS perbaikan,
			SUM(spm.status = "valid") AS valid');
		$this->db->from('spm');

		return $this->db->get()->row_array();
	}


	public function get_filtered_spm($skpd = null, $jenis = null, $status = null)
	{
		$this->db->select('s.*, sk.nm_skpd');
		$this->db->from('spm s');
		$this->db->join('skpd sk', 'sk.id_skpd = s.id_skpd');

		if ($skpd)  $this->db->where('s.id_skpd', $skpd);
		if ($jenis) $this->db->where('s.jenis_spm', $jenis);
		if ($status) $this->db->where('s.status', $status);

		return $this->db->get()->result();
	}


}
