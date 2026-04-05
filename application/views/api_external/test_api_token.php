<?php
// File: test_api_token.php

$token = isset($_GET['token']) ? $_GET['token'] : null;

if (!$token) {
    die("Token tidak ditemukan.");
}

$url = "http://localhost/spm_aklap/api_endpoint_external/external?token=" . urlencode($token);

$response = @file_get_contents($url);

if ($response === FALSE) {
    echo "Gagal mengambil data dari API";
} else {
    header('Content-Type: application/json');
    echo $response;
}
?>
