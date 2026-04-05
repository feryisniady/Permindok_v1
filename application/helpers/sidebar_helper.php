<?php defined('BASEPATH') OR exit('No direct script access allowed');

function get_sidebar_menu($id_roles)
{
    $CI =& get_instance();

    if ($id_roles == 1) {
        $CI->db->select('m.*, g.nama_group');
        $CI->db->from('menus m');
        $CI->db->join('menu_groups g', 'g.id_group = m.id_group');
        $CI->db->where('m.is_active', 1);
        $CI->db->order_by('g.id_group');
        $CI->db->order_by('m.urutan');
        $menus = $CI->db->get()->result_array();
    } else {
        $CI->db->select('m.*, g.nama_group');
        $CI->db->from('role_menus rm');
        $CI->db->join('menus m', 'm.id_menu = rm.id_menu');
        $CI->db->join('menu_groups g', 'g.id_group = m.id_group');
        $CI->db->where('rm.id_roles', $id_roles);
        $CI->db->where('rm.akses', 1);
        $CI->db->where('m.is_active', 1);
        $CI->db->order_by('g.id_group');
        $CI->db->order_by('m.urutan');
        $menus = $CI->db->get()->result_array();
    }

    $current = uri_string();

    $groupNow = '';
    $html = '';

    foreach ($menus as $m) {

        if ($groupNow != $m['nama_group']) {
            $groupNow = $m['nama_group'];
            $html .= '<li class="menu-header">'.$groupNow.'</li>';
        }

        $active = (strpos($current, $m['url']) === 0) ? 'active' : '';

        $html .= '
        <li class="'.$active.'">
            <a href="'.base_url($m['url']).'" class="nav-link">
                <i class="'.$m['icon'].'"></i>
                <span>'.$m['nama_menu'].'</span>
            </a>
        </li>';
    }

    return $html;
}
