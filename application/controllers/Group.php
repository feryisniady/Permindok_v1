<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Group extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
        cek_login();

        $this->load->model('Admin_model', 'admin');
        $this->load->library('Datatables_custom');
    }

    public function index()
    {
    	$id_role = $this->session->userdata('login_session')['id_roles']; // Ambil role dari session
    	
    	$data = [
    		'title' 		=> "Manajemen Group Menu",
            'roles'         => $this->admin->get('roles'), // Untuk dropdown assign
            'groups'        => $this->admin->get('menu_groups'),
            'all_menus'     => $this->admin->get('menus') // ini yang menyebabkan error
        ];

        $this->template->load('tmpl/layout', 'group/data', $data);
    }


    public function get_data_group()
    {

        $config = [
            'table' => 'menu_groups',
            'select' => '*',
            /*'join' => [
                ['table' => 'skpd s', 'on' => 'a.id_skpd = s.id_skpd'],
                ['table' => 'roles r', 'on' => 'a.id_roles = r.id_roles'],
            ],*/
            'column_order' => ['id_group', 'nama_group'],
            'column_search' => ['nama_group'],
            'order' => ['id_group' => 'ASC']
        ];

        $this->datatables_custom->initialize($config);

        $list   = $this->datatables_custom->get_data();
        $data   = [];
        $no     = $_POST['start'];

        foreach ($list as $row) {
            $no++;
            $data[] = [
                'no'     => $no,
                'nama_group' => $row->nama_group,
                'aksi'   => '
                <button class="btn btn-sm btn-info edit-group" data-id="'.$row->id_group.'"><i class="fa fa-edit"></i></button>
                <button class="btn btn-sm btn-danger hapus-group" data-id="'.$row->id_group.'"><i class="fa fa-trash"></i></button>'
                

            ];

        }

        echo json_encode([
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->datatables_custom->count_all(),
            "recordsFiltered" => $this->datatables_custom->count_filtered(),
            "data" => $data,
        ]);

    }

    public function simpan() 
    {

        // Validasi input kosong di server
        if (!$this->input->post('nama_group')) 
        {
            echo json_encode(["status" => "error", "message" => "Nama Group harus diisi!"]);
            return;
        }

        // Simpan ke database
        $input = $this->input->post(null, true); 
        $data = [
            'nama_group'    => $input['nama_group']
        ];

        $insert = $this->db->insert('menu_groups', $data);

        if ($insert) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menyimpan data"]);
        }
    }


    public function get($id_group)
    {
        $data = $this->admin->get('menu_groups', ['id_group' => $id_group]);
        echo json_encode($data);
    }

    public function update()
    {
        $data = $this->input->post();
        $id = $data['id_group'];
        unset($data['id_group']);

        $update = $this->admin->update('menu_groups', 'id_group', $id, $data);
        echo json_encode(['status' => $update]);
    }

    public function hapus($id_group)
    {
        $delete = $this->admin->delete('menu_groups', 'id_group', $id_group);
        echo json_encode(['status' => $delete, 'message' => $delete ? 'Berhasil dihapus' : 'Gagal hapus data']);
    }

    public function assign_role_menu()
    {
        $id_role        = $this->input->post('id_role');
        $permissions    = $this->input->post('permissions');

        // Hapus semua data lama
        $this->db->where('id_role', $id_role);
        $this->db->delete('role_menus');

        // Simpan yang baru
        if (!empty($permissions)) {
            foreach ($permissions as $perm) {
                $this->db->insert('role_menus', [
                    'id_role' => $id_role,
                    'id_menu' => $perm['id_menu'],
                    'akses'   => isset($perm['akses']) ? 1 : 0,
                    'tambah'  => isset($perm['tambah']) ? 1 : 0,
                    'edit'    => isset($perm['edit']) ? 1 : 0,
                    'hapus'   => isset($perm['hapus']) ? 1 : 0,
                    'lihat'   => isset($perm['lihat']) ? 1 : 0
                ]);
            }
        }

        echo json_encode(['status' => 'success']);
    }

    public function clear_sidebar_cache()
    {
        $this->load->driver('cache', ['adapter' => 'file']);
        $roles = $this->db->get('roles')->result();

        foreach ($roles as $role) {
            $this->cache->delete('sidebar_menu_' . $role->id_roles);
        }

        echo json_encode(['status' => true, 'message' => 'Cache sidebar berhasil dihapus']);
    }


}

/* End of file Group.php */
/* Location: ./application/controllers/Menu.php */