<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

/* load the MX_Router class */
require APPPATH . "third_party/MX/Controller.php";

/**
 * Description of my_controller
 *
 * @author Administrator
 */
class MY_Controller extends MX_Controller {

    function __construct() {
        parent::__construct();
        if (version_compare(CI_VERSION, '2.1.0', '<')) {
            $this->load->library('session');
            $this->load->library('security');
            $this->load->library('Rbac');

            $controller = strtolower($this->router->fetch_class());

            $whitelist = ['auth','login','dashboard','welcome'];

            if (!in_array($controller, $whitelist)) {
                $this->rbac->require_current();
            }
        }
    }

    protected function load_dynamic_db($module_name)
    {
        $this->load->model('Db_config_model');
        $db_config = $this->Db_config_model->get_db_config($module_name);
        if (!$db_config) {
            show_error("Konfigurasi database untuk modul '{$module_name}' tidak ditemukan.");
        }

        $db_conn = [
            'hostname' => $db_config->hostname,
            'username' => $db_config->username,
            'password' => $db_config->password,
            'database' => $db_config->database,
            'dbdriver' => 'mysqli',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production'),
        ];

        return $this->load->database($db_conn, TRUE);
    }

   
}

/* End of file MY_Controller.php */
/* Location: ./application/core/MY_Controller.php */