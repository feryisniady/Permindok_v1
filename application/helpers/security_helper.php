<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper: security_helper_ext
 * Tujuan: Menangani hardening keamanan umum pada aplikasi CI3.
 */

if ( ! function_exists('sanitize_path')) {
    function sanitize_path($path) {
        // Hilangkan ../, ..\, %, dan null byte
        $clean_path = str_replace(array('../', '..\\', '%00', '..'), '', $path);
        return basename(realpath($clean_path));
    }
}

if ( ! function_exists('set_security_headers')) {
    function set_security_headers() {
        header("X-Frame-Options: DENY");
        header("X-Content-Type-Options: nosniff");
        header("X-XSS-Protection: 1; mode=block");
        header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; object-src 'none';");
        header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");
        header_remove("X-Powered-By");
    }
}

if ( ! function_exists('secure_cookie_config')) {
    function secure_cookie_config($name, $value, $expire = 3600) {
        setcookie($name, $value, [
            'expires' => time() + $expire,
            'path' => '/',
            'secure' => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
    }
}
