<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Sekolah extends MY_Controller {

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

		$login = $this->session->userdata('login_session');
		$id_role = $login['id_roles'];

		$data = [
			'title' => 'Manajemen Sekolah',
			'sekolah'	=> $this->admin->get('asal_sekolah')
		];

		$this->template->load('tmpl/layout', 'sekolah/data', $data);
	}


	public function ajax_list() {
		

		$config = [
			'table' => 'asal_sekolah as',
			'select' => '*',
			/*'join' => [
				['table' => 'skpd s', 'on' => 'a.id_skpd = s.id_skpd'],
				['table' => 'roles r', 'on' => 'a.id_roles = r.id_roles'],
			],*/
			'column_order' => ['as.id_sekolah', 'as.nm_sekolah', 'as.alamat', 'as.status'],
			'column_search' => ['as.nm_sekolah', 'as.alamat', 'as.status'],
			'order' => ['as.id_sekolah' => 'asc']
		];

		$this->datatables_custom->initialize($config);

		$list 	= $this->datatables_custom->get_data();
		$data 	= [];
		$no 	= $_POST['start'];

		foreach ($list as $row) {
			$no++;

			$aksi = '';
			
			if (cek_akses('edit')) {
				$aksi .= '<button class="btn btn-sm btn-info edit-sekolah" data-id="'.$row->id_sekolah.'"><i class="fa fa-edit"></i></button>';
			}

			if (cek_akses('hapus')) {
				$aksi .= '<button class="btn btn-sm btn-danger hapus-sekolah" data-id="'.$row->id_sekolah.'"><i class="fa fa-trash"></i></button>';
			}

			$data[] = [
				'no'     => $no,
				'nm_sekolah' => $row->nm_sekolah,
				'alamat'   	 => $row->alamat,
				'status'  	 => $row->status,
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


	/*Fungsi Simpan/Update*/
	public function simpan() 
	{
		$id_sekolah = $this->input->post('id_sekolah');
		$data 		= $this->input->post(null, true);

		if ($id_sekolah) {
			$this->db->update('asal_sekolah', $data, ['id_sekolah' => $id_sekolah]);
		} else {
			$this->db->insert('asal_sekolah', $data);
		}

		echo json_encode(["status" => "success", "message" => "Data sekolah berhasil disimpan"]);

	}

	public function get($id_sekolah) {
		$data = $this->db->get_where('asal_sekolah', ['id_sekolah' => $id_sekolah])->row_array();
		echo json_encode($data);
	}

	public function hapus($id_sekolah) {
		$this->db->delete('asal_sekolah', ['id_sekolah' => $id_sekolah]);
		echo json_encode(['status' => true]);
	}

}

/* End of file Sekolah.php */
/* Location: ./application/controllers/Sekolah.php */