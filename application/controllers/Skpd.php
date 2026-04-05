<?php
// File: application/controllers/User.php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Skpd extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		cek_login();
		$this->load->model('Skpd_model', 'skpd');
		$this->load->model('Admin_model', 'admin');
		$this->load->library('Datatables_custom');
	}

	public function index()
	{

		if (!cek_akses('akses')) {
			show_error('Anda tidak punya akses ke halaman ini', 403, 'Akses Ditolak');
		}

		$id_role = $this->session->userdata('login_session')['id_roles'];
		// $id_role = $login['id_roles'];

		$data = [
			'title' => 'Manajemen SKPD',
			'skpd' 	=> $this->admin->get('skpd')
		];

		$this->template->load('tmpl/layout', 'skpd/data', $data);
	}


	public function ajax_list() {
		

		$config = [
			'table' => 'skpd a',
			'select' => 'a.*',
			/*'join' => [
				['table' => 'skpd s', 'on' => 'a.id_skpd = s.id_skpd'],
				['table' => 'roles r', 'on' => 'a.id_roles = r.id_roles'],
			],*/
			'column_order' => ['a.id_skpd', 'a.nm_skpd', 'a.alamat_skpd'],
			'column_search' => ['a.nm_skpd', 'a.alamat_skpd'],
			'order' => ['a.id_skpd' => 'desc']
		];

		$this->datatables_custom->initialize($config);

		$list 	= $this->datatables_custom->get_data();
		$data 	= [];
		$no 	= $_POST['start'];

		foreach ($list as $row) {
			$no++;

			$aksi = '';
			
			if (cek_akses('edit')) {
				$aksi .= '<button class="btn btn-sm btn-info edit-skpd" data-id="'.$row->id_skpd.'"><i class="fa fa-edit"></i></button>';
			}

			if (cek_akses('hapus')) {
				$aksi .= '<button class="btn btn-sm btn-danger hapus-skpd" data-id="'.$row->id_skpd.'"><i class="fa fa-trash"></i></button>';
			}

			$data[] = [
				'no'     	=> $no,
				'nm_skpd'	=> $row->nm_skpd,
				'alamat_skpd'   => $row->alamat_skpd,
				'aksi'   		=> $aksi

			];

		}

		echo json_encode([
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->datatables_custom->count_all(),
			"recordsFiltered" => $this->datatables_custom->count_filtered(),
			"data" => $data,
		]);
	}


	public function simpan() 
	{
		$input 	= $this->input->post(null, true);

		$insert = $this->db->insert('skpd', $input);

		if ($insert) {
			echo json_encode(["status" => "success"]);
		} else {
			echo json_encode(["status" => "error", "message" => "Gagal menyimpan data"]);
		}
	}

	public function get($id_skpd) {
		$data = $this->db->get_where('skpd', ['id_skpd' => $id_skpd])->row_array();
		echo json_encode($data);
	}

	public function update() 
	{
		$data = $this->input->post(null, true);
		$id_skpd = $data['id_skpd'];

		if (!$id_skpd) {
			echo json_encode(['status' => false, 'message' => 'ID SKPD tidak ditemukan']);
			return;
		}


		$updated = $this->db->update('skpd', $data, ['id_skpd' => $id_skpd]);

		if ($updated) {
			echo json_encode(['status' => true]);
		} else {
			echo json_encode(['status' => false, 'message' => 'Gagal update data pengguna']);
		}
	}


	public function hapus($id_skpd) {
		$this->db->delete('skpd', ['id_skpd' => $id_skpd]);
		echo json_encode(['status' => true]);
	}



}
