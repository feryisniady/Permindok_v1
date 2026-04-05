<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Menu extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
        cek_login();

        $this->load->model('Admin_model', 'admin');
        $this->load->model('Role_model', 'role');
        $this->load->model('Menu_model', 'menu');
        $this->load->library('Datatables_custom');
    }

    public function index()
    {

        if (!cek_akses('akses')) {
            $this->load->view('errors/html/akses_ditolak');
            return;
        }
        


    	$id_role = $this->session->userdata('login_session')['id_roles']; // Ambil role dari session
    	
    	$data = [
    		'title' 		=> "Manajemen Menu",
            'roles'         => $this->admin->get('roles'), // Untuk dropdown assign
            'groups'        => $this->admin->get('menu_groups'),
            'all_menus'     => $this->admin->get('menus') // ini yang menyebabkan error
        ];

        $this->template->load('tmpl/layout', 'menu/data', $data);
    }


    public function get_data_menu()
    {

        $config = [
            'table' => 'menus m',
            'select' => 'm.*',
            /*'join' => [
                ['table' => 'skpd s', 'on' => 'a.id_skpd = s.id_skpd'],
                ['table' => 'roles r', 'on' => 'a.id_roles = r.id_roles'],
            ],*/
            'column_order' => ['m.id_menu', 'm.nama_menu'],
            'column_search' => ['m.nama_menu'],
            'order' => ['m.id_menu' => 'ASC']
        ];

        $this->datatables_custom->initialize($config);

        $list   = $this->datatables_custom->get_data();
        $data   = [];
        $no     = $_POST['start'];

        foreach ($list as $row) {
            $no++;

            $aksi = '';
            
            if (cek_akses('edit')) {
                $aksi .= '<button class="btn btn-sm btn-info edit-menu" data-id="'.$row->id_menu.'"><i class="fa fa-edit"></i></button>';
            }

            if (cek_akses('hapus')) {
                $aksi .= ' <button class="btn btn-sm btn-danger hapus-menu" data-id="'.$row->id_menu.'"><i class="fa fa-trash"></i></button>';
            }

            

            $data[] = [
                'no'     => $no,
                'nama_menu' => $row->nama_menu,
                'url'       => $row->url,
                'icon'      => $row->icon,
                'urutan'    => $row->urutan,
                'status'    => ($row->is_active == 1 
                    ? '<span class="badge badge-success">Aktif</span>' 
                    : '<span class="badge badge-danger">Nonaktif</span>'),
                'aksi'   => $aksi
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
        if (!$this->input->post('nama_menu') || !$this->input->post('url') || 
            !$this->input->post('icon') || !$this->input->post('status')) 
        {
            echo json_encode(["status" => "error", "message" => "Semua kolom harus diisi!"]);
            return;
        }


        $c_date = date("Y-m-d H:i:s");

        // Simpan ke database
        $input = $this->input->post(null, true); 
        $data = [
            'nama_menu'     => $input['nama_menu'],
            'url'           => $input['url'],
            'icon'          => $input['icon'],
            'id_group'      => $input['id_group'],
            'urutan'        => $input['urutan_menu'],
            'is_active'     => $input['status']
        ];

        $insert = $this->db->insert('menus', $data);

        if ($insert) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menyimpan data"]);
        }
    }


    public function get($id)
    {
        $data = $this->menu->getById($id); 
        echo json_encode($data);
    }

    public function update()
    {
        $data = $this->input->post();
        $id = $data['id_menu'];
        unset($data['id_menu']);

        $update = $this->menu->update($id, $data);
        echo json_encode(['status' => $update]);
    }

    public function hapus($id)
    {
        $delete = $this->menu->delete($id);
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

/* End of file Menu.php */
/* Location: ./application/controllers/Menu.php */