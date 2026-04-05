<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * 🔹 Mengecek apakah user memiliki akses global lintas SKPD
 * Role: Superadmin (1), Admin Evlap (2), Admin PTL (19)
 */
function is_global_access()
{
    $CI = &get_instance();
    $session = $CI->session->userdata('login_session');
    $id_roles = (int)($session['id_roles'] ?? 0);

    return in_array($id_roles, [1, 2]);
}

/**
 * 🔹 Mengecek apakah user boleh melakukan verifikasi dokumen
 * Role: Superadmin (1), Admin Evlap (2)
 */
function can_verify()
{
    $CI = &get_instance();
    $session = $CI->session->userdata('login_session');
    $id_roles = (int)($session['id_roles'] ?? 0);

    return in_array($id_roles, [1, 2]);
}

/**
 * 🔹 Ambil id SKPD user login
 */
function get_login_skpd()
{
    $CI = &get_instance();
    $session = $CI->session->userdata('login_session');
    return $session['id_skpd'] ?? null;
}

/**
 * 🔹 Ambil id user login (digunakan untuk log verifikasi)
 */
function get_login_user_id()
{
    $CI = &get_instance();
    $session = $CI->session->userdata('login_session');
    return $session['id_user'] ?? null;
}

/**
 * 🔹 Ambil ID role dari session login
 */
function get_login_role()
{
    $CI = &get_instance();
    $session = $CI->session->userdata('login_session');
    return (int)($session['id_roles'] ?? 0);
}
