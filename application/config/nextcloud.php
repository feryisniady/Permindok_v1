<?php defined('BASEPATH') OR exit('No direct script access allowed');

$config['nextcloud'] = [
    // wajib: base DAV sampai /remote.php/dav/files
    'dav_base'    => 'https://ruangdata.sampangkab.go.id/remote.php/dav/files',
    'username'    => 'fery',
    'password'    => 'wPN+29HhaE^!V',
    'base_folder' => 'LHKPN', // root khusus modul
    'timeout'     => 60,
    'verify_ssl'  => true,   // dev self-signed? set false
];
