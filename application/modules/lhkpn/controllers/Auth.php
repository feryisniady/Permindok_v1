<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MX_Controller {

	public function __construct()
	{
		parent::__construct();
	}

	public function index()
	{
		$data = [
			'title' => "Login"
		];
		
		$this->template->load('templates/auth', 'auth/login', $data);
	}

}

/* End of file Auth.php */
/* Location: ./application/controllers/Auth.php */