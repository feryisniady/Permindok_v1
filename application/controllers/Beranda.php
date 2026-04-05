<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Beranda extends MY_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->model('Admin_model', 'admin');
		$this->load->library('session');
		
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


    public function index()
    {
    	/*Kode Captcha*/
    	$input  		= $this->input->post(null, true);
    	$_key   		= $this->_generate_captcha();

    	$data = [
    		'title'			=> "SitemanAPIP",
    		'_key'  		=> $_key
    	];

    	$this->load->view('beranda', $data);
    }


}

/* End of file Beranda.php */
/* Location: ./application/controllers/Beranda.php */