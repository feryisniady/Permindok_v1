<?php

/*function cek_login()
{
    $ci = get_instance();
    if (!$ci->session->has_userdata('login_session')) {
        redirect('block');
    }
}*/

function cek_login()
{
    $ci = &get_instance();
    $session = $ci->session->userdata('login_session');

    if (!$session || empty($session['id_users'])) {
        redirect('block');
        exit;
    }
}


function login_data($key = null)
{
    $ci = &get_instance();
    $session = $ci->session->userdata('login_session');

    if ($key === null) {
        return $session; // ambil semua array login_session
    }

    return isset($session[$key]) ? $session[$key] : null;
}


function is_role($role_name)
{
    $ci = &get_instance();
    $session = $ci->session->userdata('login_session');

    return isset($session['role']) && strtolower($session['role']) === strtolower($role_name);
}


/*function is_admin()
{
    $ci = get_instance();
    $role = $ci->session->userdata('login_session')['role'];

    $status = true;

    if ($role != 1) {
        $status = false;
    }

    return $status;
}

function is_petugas()
{
    $ci = get_instance();
    $role = $ci->session->userdata('login_session')['role'];

    $status = true;

    if ($role != 2) {
        $status = false;
    }

    return $status;
}

function is_pelapor()
{
    $ci = get_instance();
    $role = $ci->session->userdata('login_session')['role'];

    $status = true;

    if ($role != 3) {
        $status = false;
    }

    return $status;
}*/


function set_pesan($pesan, $tipe = true)
{
    $ci = get_instance();
    if ($tipe) {
        $ci->session->set_flashdata('pesan', 
            "<div class='alert alert-success'>
            <span class='icon'>
            <i class='fas fa-check'></i>
            </span>
            <strong> {$pesan}</strong>
            </div>");
    } else {
        $ci->session->set_flashdata('pesan', 
            "<div class='alert alert-danger'>
            <span class='icon'>
            <i class='fas fa-exclamation-triangle'></i>
            </span>
            <strong> {$pesan}</strong>
            </div>");
    }
}


function userdata($field)
{
    $ci = &get_instance();
    $ci->load->model('Admin_model', 'admin');
    $userId = $ci->session->userdata('login_session')['id_users'];
    return $ci->admin->get('user', ['id_users' => $userId])[$field];
}


function output_json($data)
{
    $ci = get_instance();
    $data = json_encode($data);
    $ci->output->set_content_type('application/json')->set_output($data);
}
