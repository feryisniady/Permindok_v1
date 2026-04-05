<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Menu_model extends CI_Model {

	private $table = 'menus'; // Nama tabel di database

	
    private function is_superadmin($id_roles) {
        $role = $this->db->get_where('roles', ['id_roles' => $id_roles])->row_array();
        return $role && strtolower($role['nama_role']) === 'superadmin';
    }

	public function get_all()
	{
	    return $this->db->get('menus')->result_array();
	}

	public function get_menus_by_role($id_roles) 
    {
        if ($this->is_superadmin($id_roles)) {
            return $this->db->get('menus')->result_array();
        }

        $this->db->select('g.nama_group, g.id_group, m.nama_menu, m.url, m.icon');
        $this->db->from('menu_groups g');
        $this->db->join('menus m', 'm.id_group = g.id_group');
        $this->db->join('role_menus rm', 'rm.id_menu = m.id_menu');
        $this->db->where('rm.id_roles', $id_roles);
        $this->db->where('rm.akses', 1);
        $this->db->order_by('g.id_group, m.urutan', 'ASC');

        return $this->db->get()->result_array();
    }

	public function get_menus($limit, $start) {
		$this->db->limit($limit, $start);
		return $this->db->get($this->table)->result_array();
	}

	public function count_all_roles() {
		return $this->db->count_all($this->table);
	}

	public function insert($data) 
	{
		return $this->db->insert('menus', $data);
	}

	public function getById($id) 
	{
		return $this->db->get_where('menus', ['id_menu' => $id])->row_array();
	}

	public function update($id, $data) 
	{
		return $this->db->update('menus', $data, ['id_menu' => $id]);
	}

	public function delete($id) 
	{
		return $this->db->delete('menus', ['id_menu' => $id]);
	}


}

/* End of file Menu_model.php */
/* Location: ./application/models/Menu_model.php */