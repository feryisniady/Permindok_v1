<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Role_model extends CI_Model 
{

    public function get_roles() {
        return $this->db->get('roles')->result_array();
    }

    public function get_menus() {
        return $this->db->get('menus')->result_array();
    }

    public function add_role($data) {
        return $this->db->insert('roles', $data);
    }

    public function delete_role($id) {
        return $this->db->delete('roles', ['id_roles' => $id]);
    }


    public function get_role_name($id_roles) 
    {
        $role = $this->db->get_where('roles', ['id_roles' => $id_roles])->row();
        return $role ? $role->nama_role : '';
    }



    public function add_menu($data) {
        return $this->db->insert('menus', $data);
    }

    public function assign_menu_to_role($data) {
        // Hapus dulu permission yang lama
        if (!empty($data)) {
            $id_roles = $data[0]['id_roles'];
            $this->db->where('id_roles', $id_roles);
            $this->db->delete('role_menus');
        }

        return $this->db->insert_batch('role_menus', $data);
    }

    public function get_permission_by_role($id_roles)
    {
        $query = $this->db->get_where('role_menus', ['id_roles' => $id_roles]);
        $result = $query->result_array();

        $permissions = [];
        foreach ($result as $row) {
            $permissions[$row['id_menu']] = [
                'akses'  => $row['akses'],
                'tambah' => $row['tambah'],
                'edit'   => $row['edit'],
                'hapus'  => $row['hapus'],
                'lihat'  => $row['lihat']
            ];
        }

        return $permissions;
    }


    public function get_menu_names_by_role($id_roles) 
    {
        $this->db->select('m.nama_menu, m.url, m.icon');
        $this->db->from('role_menus r');
        $this->db->join('menus m', 'm.id_menu = r.id_menu');
        $this->db->where('r.id_roles', $id_roles);
        $this->db->where('r.akses', 1);
        return array_column($this->db->get()->result_array(), 'nama_menu');
    }


    public function get_menus_by_role($id_roles) 
    {
        if ($this->is_superadmin($id_roles)) {
            return $this->db->get('menus')->result_array();
        }

        $this->db->select('m.*');
        $this->db->from('menus m');
        $this->db->join('role_menus r', 'm.id_menu = r.id_menu');
        $this->db->where('r.id_roles', $id_roles);
        $this->db->where('r.akses', 1); // ⬅️ Penting agar hanya menu yang diakses yang ditampilkan
        // $this->db->order_by('m.nama_menu', 'ASC');
        return $this->db->get()->result_array();
    }


    public function get_role_permission($id_roles, $id_menu) {
        return $this->db->get_where('role_menus', [
            'id_roles' => $id_roles,
            'id_menu' => $id_menu
        ])->row_array();
    }

    public function toggleMenuStatus($id_menu) {
        $menu = $this->db->get_where('menus', ['id_menu' => $id_menu])->row();
        if ($menu) {
            $status = ($menu->status == 'Active') ? 'Non-Active' : 'Active';
            $this->db->where('id_menu', $id_menu);
            $this->db->update('menus', ['status' => $status]);
        }
    }

    private function is_superadmin($id_roles) {
        $role = $this->db->get_where('roles', ['id_roles' => $id_roles])->row();
        return $role && strtolower($role->nama_role) === 'Superadmin';
    }

    /*Tampilkan data Menu sesuai Roles*/
    public function get_all_roles_with_menu()
    {
        $roles = $this->db->get('roles')->result_array();

        foreach ($roles as &$role) {
            $this->db->select('m.nama_menu, m.url, m.icon');
            $this->db->from('role_menus rmp');
            $this->db->join('menus m', 'rmp.id_menu = m.id_menu', 'LEFT');
            $this->db->where('rmp.id_roles', $role['id_roles']);
            $this->db->where('rmp.akses', 1);   
            $menus = $this->db->get()->result_array();

            $role['menus'] = array_column($menus, 'nama_menu');
        }

        return $roles;
    }




    public function assign_menus_to_role($id_roles, $menu_ids)
    {
        $this->db->delete('role_menus', ['id_roles' => $id_roles]);

        foreach ($menu_ids as $id_menu) {
            $this->db->insert('role_menus', [
                'id_roles' => $id_roles,
                'id_menu' => $id_menu,
                'akses' => 1,
                'tambah' => 0,
                'edit' => 0,
                'hapus' => 0,
                'lihat' => 0
            ]);
        }
    }

    

}
