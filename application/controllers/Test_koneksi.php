<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Test_koneksi extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Db_config_model', 'dbconfig');
    }

    public function index() 
    {
        $data = [
            'title'     => "List Koneksi",
            'list_db'   => $this->dbconfig->get_all()
        ];

        $this->template->load('tmpl/layout','auth/cek_koneksi', $data);
    }


    public function cek_koneksi($getId) {
        $config = $this->dbconfig->get_by_id($getId);
        $conn   = @mysqli_connect($config->hostname, $config->username, $config->password, $config->database);

        if ($conn) {
            echo json_encode(['status' => 'success', 'message' => 'Connected']);
            mysqli_close($conn);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal: ' . mysqli_connect_error()]);
        }
    }
}

/* End of file  */
/* Location: ./application/controllers/Test_koneksi */