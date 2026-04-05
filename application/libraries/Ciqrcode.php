<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Ciqrcode {
    function __construct() {
        require_once APPPATH . '/third_party/phpqrcode/qrlib.php';
    }

    public function generate($params = array()) {
        if (isset($params['savename'])) {
            QRcode::png($params['data'], $params['savename'], $params['level'] ?? 'L', $params['size'] ?? 4, 2);
        } else {
            QRcode::png($params['data']);
        }
    }
}
