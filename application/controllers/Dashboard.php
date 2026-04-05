<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek apakah user sudah login
        cek_login();

        $this->load->model('Admin_model', 'admin');
        $this->load->model('Role_model', 'role');
        $this->load->model('Menu_model', 'menu');
    }

    public function index() 
    {

        $id_role = $this->session->userdata('login_session')['id_roles']; // Ambil role dari session

        $data = [
            'title'         => "Dashboard Superadmin"
        ];

        $this->template->load('tmpl/layout', 'dashboard', $data);
    }


}

/* End of file Dashboard.php */
/* Location: ./application/controllers/Dashboard.php */