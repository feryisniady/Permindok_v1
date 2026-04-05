<?php
// Controller: application/controllers/Api_monitoring.php

class Api_monitoring extends MY_Controller {
    public function __construct() {
        parent::__construct();
        cek_login();
        $this->load->model('Api_model_external', 'api_ext');
    }

    public function index() {
        $data['title'] = 'Dashboard Monitoring API';
        $this->template->load('tmpl/layout', 'api_monitoring/index', $data);
    }

    public function ajax_usage_data() {
        $result = $this->api_ext->get_api_usage_summary();
        echo json_encode(['data' => $result]);
    }
}
