<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

function get_sidebar_menu($id_roles)
{
    $CI =& get_instance();
    $CI->load->database();

    // Cek apakah superadmin
    $is_superadmin = $CI->db->get_where('roles', ['id_roles' => $id_roles])->row('nama_role') === 'Superadmin';

    if ($is_superadmin) {
        $query = "
        SELECT g.nama_group, m.*
        FROM menus m
        JOIN menu_groups g ON m.id_group = g.id_group
        WHERE m.is_active = 1
        ORDER BY g.id_group ASC, m.urutan ASC
        ";
    } else {
        $query = "
        SELECT g.nama_group, m.*
        FROM role_menus rm
        JOIN menus m ON rm.id_menu = m.id_menu
        JOIN menu_groups g ON m.id_group = g.id_group
        WHERE rm.id_roles = ? AND rm.akses = 1 AND m.is_active = 1
        ORDER BY g.id_group ASC, m.urutan ASC
        ";
    }

    $menus = $is_superadmin 
    ? $CI->db->query($query)->result_array()
    : $CI->db->query($query, [$id_roles])->result_array();

    // Render HTML menu
    $output = '';
    $current_group = '';

    foreach ($menus as $menu) {
        if ($menu['nama_group'] !== $current_group) {
            $current_group = $menu['nama_group'];
            $output .= '<li class="menu-header">' . $current_group . '</li>';
        }

        // Deteksi menu aktif
        $active = (uri_string() === $menu['url']) ? 'active' : '';

        $output .= '
        <li class="dropdown ' . $active . '">
        <a class="nav-link" href="' . base_url($menu['url']) . '">
        <i class="' . $menu['icon'] . '"></i> 
        <span>' . $menu['nama_menu'] . '</span>
        </a>
        </li>';
    }

    return $output;
}


function is_superadmin() {
    $ci = get_instance();
    $session = $ci->session->userdata('login_session');
    
    if (!isset($session['role'])) return false;

    return strtolower($session['role']) === 'superadmin';
}

/*FUngsi ORI*/
/*function cek_akses($aksi)
{
    $ci = get_instance();
    $id_role = $ci->session->userdata('login_session')['id_roles'];

    // Jika superadmin, lewati semua pengecekan
    if (is_superadmin()) return true;

    $controller = $ci->router->fetch_class();

    $menu = $ci->db->get_where('menus', ['url' => $controller])->row();
    if (!$menu) return false;

    $akses = $ci->db->get_where('role_menus', [
        'id_menu'  => $menu->id_menu,
        'id_roles' => $id_role
    ])->row();

    if (!$akses) return false;

    switch ($aksi) {
        case 'akses': return $akses->akses == 1;
        case 'tambah': return $akses->tambah == 1;
        case 'edit': return $akses->edit == 1;
        case 'hapus': return $akses->hapus == 1;
        default: return false;
    }
}*/


/*function cek_akses($aksi)
{
    $ci = get_instance();
    $id_role = $ci->session->userdata('login_session')['id_roles'];

    // Jika superadmin, lewati semua pengecekan
    if (is_superadmin()) return true;

    $folder     = trim($ci->router->fetch_directory(), '/');
    $controller = $ci->router->fetch_class();
    $url        = $folder ? $folder . '/' . $controller : $controller;

    $menu = $ci->db->get_where('menus', ['url' => $url])->row();
    if (!$menu) return false;

    $akses = $ci->db->get_where('role_menus', [
        'id_menu'  => $menu->id_menu,
        'id_roles' => $id_role
    ])->row();

    if (!$akses) return false;

    switch ($aksi) {
        case 'akses': return $akses->akses == 1;
        case 'tambah': return $akses->tambah == 1;
        case 'edit': return $akses->edit == 1;
        case 'hapus': return $akses->hapus == 1;
        case 'lihat': return $akses->lihat == 1;
        default: return false;
    }
}*/

function cek_akses($aksi)
{
    $ci = get_instance();
    $id_role = (int)($ci->session->userdata('login_session')['id_roles'] ?? 0);

    // Superadmin by ID
    if ($id_role === 1) return true;
    if ($id_role <= 0) return false;

    $aksi = strtolower(trim((string)$aksi));
    $allowed = ['akses','tambah','edit','hapus','lihat'];
    if (!in_array($aksi, $allowed, true)) return false;

    // URI publik (routes-friendly)
    $uri_full = trim(uri_string(), '/');
    $seg1 = trim((string)$ci->uri->segment(1), '/');
    $seg2 = trim((string)$ci->uri->segment(2), '/');

    // candidate menu url (prioritas)
    $candidates = [];

    // 1) HMVC module/alias: epermenperin/md
    if ($seg1 !== '' && $seg2 !== '') {
        $candidates[] = $seg1 . '/' . $seg2;
    }

    // 2) Controller utama: pengguna
    if ($seg1 !== '') {
        $candidates[] = $seg1;
    }

    // 3) fallback: full uri (kalau ada yang kamu simpan lengkap)
    if ($uri_full !== '') {
        $candidates[] = $uri_full;
    }

    $id_menu = 0;
    foreach ($candidates as $url_menu) {
        $menu = $ci->db->select('id_menu')
        ->from('menus')
        ->where('url', $url_menu)
        ->limit(1)
        ->get()
        ->row();
        if ($menu) {
            $id_menu = (int)$menu->id_menu;
            break;
        }
    }

    if ($id_menu <= 0) return false;

    $akses = $ci->db->get_where('role_menus', [
        'id_roles' => $id_role,
        'id_menu'  => $id_menu
    ])->row();

    if (!$akses) return false;

    return ((int)($akses->{$aksi} ?? 0) === 1);
}


