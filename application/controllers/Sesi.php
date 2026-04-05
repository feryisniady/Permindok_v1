<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
date_default_timezone_set('Asia/Jakarta');

class Sesi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		cek_login();

		$this->load->model('Admin_model', 'admin');
	}

	public function index()
	{

		if (!cek_akses('akses')) {
			show_error('Anda tidak punya akses ke halaman ini', 403, 'Akses Ditolak');
		}

		$login 		= $this->session->userdata('login_session');
		$id_role 	= $login['id_roles'];

		$data = [
			'title' => 'Manajemen Sesi Ujian',
			'sesi'	=> $this->admin->get('jadwal_sesi')
		];

		$this->template->load('tmpl/layout', 'jadwal_sesi/data', $data);
	}


	public function ajax_list() {
		

		$config = [
			'table' => 'jadwal_sesi j',
			'select' => '*',
			/*'join' => [
				['table' => 'skpd s', 'on' => 'a.id_skpd = s.id_skpd'],
				['table' => 'roles r', 'on' => 'a.id_roles = r.id_roles'],
			],*/
			'column_order' => ['j.id_sesi'],
			'column_search' => ['j.nama_sesi'],
			'order' => ['j.id_sesi' => 'asc']
		];

		$this->datatables_custom->initialize($config);

		$list 	= $this->datatables_custom->get_data();
		$data 	= [];
		$no 	= $_POST['start'];

		foreach ($list as $row) {
			$no++;

			$aksi = '';
			
			if (cek_akses('edit')) {
				$aksi .= '<button class="btn btn-sm btn-info editSesi" data-id="'.$row->id_sesi.'"><i class="fa fa-edit"></i></button>';
			}

			if (cek_akses('hapus')) {
				$aksi .= '<button class="btn btn-sm btn-danger hapusSesi" data-id="'.$row->id_sesi.'"><i class="fa fa-trash"></i></button>';
			}

			$data[] = [
				'no'     => $no,
				'nama_sesi' 		=> $row->nama_sesi,
				'waktu_mulai'   	=> $row->waktu_mulai,
				'waktu_selesai'     => $row->waktu_selesai,
				'aktif'  	 		=> $row->aktif,
				'aksi'				=> $aksi
			];

		}

		echo json_encode([
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->datatables_custom->count_all(),
			"recordsFiltered" => $this->datatables_custom->count_filtered(),
			"data" => $data,
		]);
	}

	/*Fungsi Simpan/Update*/
	public function simpan() 
	{
		$id_sesi 	= $this->input->post('id_sesi');
		$data 		= $this->input->post(null, true);

		if ($id_sesi) {
			$this->db->update('jadwal_sesi', $data, ['id_sesi' => $id_sesi]);
		} else {
			$this->db->insert('jadwal_sesi', $data);
		}

		echo json_encode(["status" => "success", "message" => "Jadwal Ujian berhasil disimpan"]);

	}

	public function get($id_sesi) {
		$data = $this->db->get_where('jadwal_sesi', ['id_sesi' => $id_sesi])->row_array();
		echo json_encode($data);
	}

	public function hapus($id_sesi) {
		$this->db->delete('jadwal_sesi', ['id_sesi' => $id_sesi]);
		echo json_encode(['status' => true]);
	}

}

/* End of file Sesi.php */
/* Location: ./application/controllers/Sesi.php */