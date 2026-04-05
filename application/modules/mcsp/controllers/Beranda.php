<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Beranda extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

        // 🔹 Koneksi database dinamis MCSP
		$this->load->model('Db_config_model');
		$this->load->model('M_Mcsp', 'mcsp');

		$db_config = $this->Db_config_model->get_db_config('mcsp');
		if (!$db_config) {
			show_error('Konfigurasi database MCSP tidak ditemukan.');
		}

		$db_conn = [
			'hostname' => $db_config->hostname,
			'username' => $db_config->username,
			'password' => $db_config->password,
			'database' => $db_config->database,
			'dbdriver' => 'mysqli',
			'db_debug' => (ENVIRONMENT !== 'production'),
			'char_set' => 'utf8',
			'dbcollat' => 'utf8_general_ci',
		];

		$this->db_mcsp = $this->load->database($db_conn, TRUE);
		$this->mcsp->set_db($this->db_mcsp);
	}

	private function _generate_captcha()
	{
		$alphabet   = '0812113630271212201701234567893110';
		$captcha    = '';
		for ($i = 0; $i < 5; $i++) {
			$captcha .= $alphabet[rand(0, strlen($alphabet) - 1)];
		}

        // Simpan ke session (lowercase untuk validasi fleksibel)
		$this->session->set_userdata('captcha_code', strtolower($captcha));
		return $captcha;
	}

	/** Halaman Beranda Publik MCSP */
	public function index()
	{
		/*Kode Captcha*/
		$input          = $this->input->post(null, true);
		$_key           = $this->_generate_captcha();
		$tahun  = date('Y');

		$data = [
			'title'     => 'Dashboard Publik MCSP',
			'_key'      => $_key,
			'tahun'     => $tahun,
			'list_area' => $this->mcsp->get_list_area($tahun),
			'rekap'     => $this->mcsp->get_rekap_publik($tahun)
		];

		$this->load->view('beranda', $data);
	}


	public function api_infografis_area()
	{
		$tahun      = $this->input->get('tahun') ?: date('Y');
        $start_date = $this->input->get('start_date'); // opsional
        $end_date   = $this->input->get('end_date');   // opsional
        $id_area    = $this->input->get('id_area');    // opsional

        $q = $this->mcsp->get_rekap_area_filtered($tahun, $start_date, $end_date, $id_area);

        $total_dok = $q['total']['total'];
        $upload    = $q['total']['upload'];

        $res = [
        	'summary' => [
        		'persen_upload'      => $total_dok > 0 ? round(($upload / $total_dok) * 100, 2) : 0,
        		'persen_diterima'    => $upload   > 0 ? round(($q['total']['ok']   / $upload) * 100, 2) : 0,
        		'persen_ditolak'     => $upload   > 0 ? round(($q['total']['no']   / $upload) * 100, 2) : 0,
        		'persen_belum_verif' => $upload   > 0 ? round(($q['total']['wait'] / $upload) * 100, 2) : 0,
        	],
        	'rows' => $q['rows'],
        	'total'=> $q['total'],
        ];

        $this->output->set_content_type('application/json')->set_output(json_encode($res));
    }

    public function api_infografis_adopsi()
    {
    	$tahun = $this->input->get('tahun') ?: date('Y');
    	$data   = $this->mcsp->get_rekap_grouped_with_summary($tahun);

    	$this->output
    	->set_content_type('application/json')
    	->set_output(json_encode($data));
    }

    public function get_data()
    {
    	$tahun = $this->input->get('tahun') ?: date('Y');

    	$data = $this->mcsp->get_monitoring_upload_auto($tahun);

    	echo json_encode([
    		'status' => true,
    		'data'   => $data
    	]);
    }



}
