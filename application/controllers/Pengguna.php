<?php
defined('BASEPATH') OR exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Pengguna extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		cek_login();
		$this->load->model('Auth_model', 'auth');
		$this->load->model('Pengguna_model', 'pengguna');
		$this->load->model('Menu_model', 'menu');
		$this->load->model('Admin_model', 'admin');
		$this->load->library('Datatables_custom');
	}

	public function index()
	{

		if (!cek_akses('akses')) {
			$this->load->view('errors/html/akses_ditolak');
		}else{

		$login = $this->session->userdata('login_session');
		$id_role = $login['id_roles'];

		$data = [
			'title' => 'Manajemen Pengguna',
			'users' => $this->pengguna->get_all(),
			'roles' => $this->admin->get('roles')
			// 'skpd'  => $this->admin->get('skpd')
		];

		$this->template->load('tmpl/layout', 'pengguna/data', $data);
		}
	}


	public function ajax_list() {
		

		$config = [
			'table' => 'users a',
			'select' => 'a.*, r.nama_role',
			'join' => [
				['table' => 'roles r', 'on' => 'a.id_roles = r.id_roles'],
			],
			'column_order' => ['a.id_users', 'a.nama'],
			'column_search' => ['a.username', 'a.nama', 'a.no_wa'],
			'order' => ['a.id_users' => 'desc']
		];

		$this->datatables_custom->initialize($config);

		$list 	= $this->datatables_custom->get_data();
		$data 	= [];
		$no 	= $_POST['start'];

		foreach ($list as $row) {
			$no++;

			$aksi = '';
			
			if (cek_akses('edit')) {
				$aksi .= '<button class="btn btn-sm btn-info edit-pengguna" data-id="'.$row->id_users.'"><i class="fa fa-edit"></i></button>';
			}

			if (cek_akses('hapus')) {
				$aksi .= '<button class="btn btn-sm btn-danger hapus-pengguna" data-id="'.$row->id_users.'"><i class="fa fa-trash"></i></button>';
			}

			$aksi .= '<button class="btn btn-sm toggle-status '.($row->is_active == 1 ? 'btn-primary' : 'btn-secondary').'" data-id="'.$row->id_users.'">
			<i class="fa '.($row->is_active == 1 ? 'fa-toggle-on' : 'fa-toggle-off').'"></i>
			</button>';

			$data[] = [
				'no'     => $no,
				'nip'    => $row->nip,
				'nama'   => $row->nama,
				'username'  => $row->username,
				'no_wa'		=> $row->no_wa,
				'role'   => $row->nama_role,
				'status' => ($row->is_active == 1 
					? '<span class="badge badge-success">Aktif</span>' 
					: '<span class="badge badge-danger">Nonaktif</span>'),
				'aksi'   => $aksi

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
		$data = $this->input->post(null, true);


		// Cek apakah username sudah terdaftar
		if ($this->auth->cek_username($data['username'])) {
			echo json_encode(['status' => false, 'message' => 'Username sudah digunakan.']);
			return;
		}


		$data['password'] 	= password_hash($data['password'], PASSWORD_DEFAULT);
		$data['is_active'] 	= isset($data['is_active']) ? 1 : 0;

		$insert = $this->db->insert('users', $data);

		if ($insert) {
			echo json_encode(["status" => "success"]);
		} else {
			echo json_encode(["status" => "error", "message" => "Gagal menyimpan data"]);
		}
	}

	public function get($id_users) {
		$data = $this->db->get_where('users', ['id_users' => $id_users])->row_array();
		echo json_encode($data);
	}

	public function update() 
	{
		$data = $this->input->post();
		$id = $data['id_users'] ?? null;

		if (!$id) {
			echo json_encode(['status' => false, 'message' => 'ID pengguna tidak ditemukan']);
			return;
		}

		unset($data['id_users']);

		if (!empty($data['password'])) {
			$data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
		} else {
			unset($data['password']);
		}

		// $data['is_active'] = isset($data['is_active']) ? 1 : 0;

		$updated = $this->db->update('users', $data, ['id_users' => $id]);

		if ($updated) {
			echo json_encode(['status' => true]);
		} else {
			echo json_encode(['status' => false, 'message' => 'Gagal update data pengguna']);
		}
	}


	public function hapus($id) {
		$this->db->delete('users', ['id_users' => $id]);
		echo json_encode(['status' => true]);
	}


	public function toggle_status()
	{
		$id 	= $this->input->post('id_users');
		$user 	= $this->db->get_where('users', ['id_users' => $id])->row();

		if ($user) {
			$new_status = $user->is_active == 1 ? 0 : 1;
			$this->db->update('users', ['is_active' => $new_status], ['id_users' => $id]);
			echo json_encode(['status' => true, 'new_status' => $new_status]);
		} else {
			echo json_encode(['status' => false, 'message' => 'User tidak ditemukan']);
		}
	}



}
