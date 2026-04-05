<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Test_nc extends MY_Controller {
    public function index(){
        echo "Start<br>";

        $file = APPPATH.'libraries/Nextcloud_client.php';
        echo "File exists? ".(file_exists($file) ? "YES" : "NO")."<br>";
        echo "Path: ".$file."<br>";

        $this->load->library('Nextcloud_client');
        echo "Loaded library OK<br>";

        echo "Object? ".(isset($this->nextcloud_client) ? "YES" : "NO")."<br>";
    }
}
