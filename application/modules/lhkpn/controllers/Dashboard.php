<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Admin_model', 'admin');
        $this->load->model('Role_model', 'role');
        $this->load->model('Menu_model', 'menu');
        $this->load->model('Db_config_model');

        $this->load->model('Lhkan_model', 'lhkan');
        $this->load->model('Response_model', 'response');
        

        // koneksi DB dinamis untuk MCSP KPK
        $db_config = $this->Db_config_model->get_db_config('sitemanapip_lokal');
        if (!$db_config) show_error('Konfigurasi DB LHKPN tidak ditemukan.');

        $db_conn = [
            'hostname' => $db_config->hostname,
            'username' => $db_config->username,
            'password' => $db_config->password,
            'database' => $db_config->database,
            'dbdriver' => 'mysqli',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production')
        ];
        $this->db_lhkpn = $this->load->database($db_conn, TRUE);
        $this->lhkan->set_db($this->db_lhkpn);
    }

    public function index() 
    {

        $data = [
            'title'     => "REKAPITULASI PENYAMPAIAN LAPORAN HARTA KEKAYAAN APARATUR NEGARA (LHKAN)",
            'nip'       =>  $this->lhkan->get('tbl_simpeg'),
            // 'bar'       =>  $this->lhkan->getMatriksLaporan1(),
            'simpeg'    =>  $this->lhkan->count('tbl_simpeg'),
            'response'  =>  $this->lhkan->count('tbl_response'),
            'status'   	=>  $this->lhkan->countResponseByCategory("Tidak Wajib LHKPN (Menyampaikan SPT Tahunan)"),
            'status1'   =>  $this->lhkan->countResponseByCategory1("Wajib LHKPN (Khusus Pejabat Eselon 2 sampai Eselon 3a)")
        ];

        $this->template->load('tmpl/dashboard', 'dashboard', $data);
    }

    
}

/* End of file Dashboard.php */
/* Location: ./application/controllers/Dashboard.php */