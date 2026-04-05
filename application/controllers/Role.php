<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Role extends MY_Controller {

    public function __construct() {
        parent::__construct();
        cek_login();

        $this->load->model('Admin_model', 'admin');
        $this->load->model('Role_model', 'role');
        $this->load->model('Menu_model', 'menu');

    }

    public function index() {
        
        $id_role = $this->session->userdata('login_session')['id_roles']; // Ambil role dari session

        $data = [
            'title'     => 'Menu Management Role',
            'roles'     => $this->role->get_all_roles_with_menu(),
            'menus'     => $this->role->get_menus()
        ];

        $this->template->load('tmpl/layout', 'role_menu/role_management', $data);
    }

    public function ajax_list() 
    {
        $this->load->library('Datatables_custom');

        $this->datatables_custom->initialize([
            'table' => 'roles',
            'select' => 'id_roles, nama_role',
            'columns' => ['id_roles', 'nama_role'],
            'order' => ['id_roles' => 'ASC']
        ]);

        $data = $this->datatables_custom->getData();

        $result = [];
        $no = $this->input->post('start');
        foreach ($data as $row) {
            $no++;
            $menus = $this->role->get_menu_names_by_role($row['id_roles']);
            $badges = '';
            foreach ($menus as $m) {
                $badges .= '<span class="badge badge-info mr-1">' . $m . '</span>';
            }

            $result[] = [
                $no,
                $row['nama_role'],
                $badges,
                '<button class="btn btn-info btn-sm edit-akses" data-id="' . $row['id_roles'] . '"><i class="fa fa-edit"></i></button>'
            ];
        }

        $output = [
            "draw" => intval($this->input->post('draw')),
            "recordsTotal" => $this->datatables_custom->countAll(),
            "recordsFiltered" => $this->datatables_custom->countFiltered(),
            "data" => $result,
        ];

        echo json_encode($output);
    }


    public function add_role() {
        $data = ['nama_role' => $this->input->post('nama_role')];
        $this->role->add_role($data);
        redirect('role');
    }

    public function delete_role($id_role) {
        $this->role->delete_role($id_role);
        redirect('role');
    }


    public function simpan_akses() 
    {
        $id_role = $this->input->post('id_roles');
        $permissions = $this->input->post('permissions');

        //Cegah update Superadmin
        $this->load->model('Role_model'); // pastikan model sudah diload
        if (strtolower($this->role->get_role_name($id_role)) === 'superadmin') {
            echo json_encode([
                'status' => 'error',
                'message' => 'Tidak boleh mengubah akses Superadmin!'
            ]);
            return;
        }

        if (!$id_role || empty($permissions)) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap!']);
            return;
        }

        // Proses hapus & insert ulang
        $this->db->where('id_roles', $id_role);
        $this->db->delete('role_menus');

        foreach ($permissions as $id_menu => $akses) {
            $this->db->insert('role_menus', [
                'id_roles' => $id_role,
                'id_menu' => $id_menu,
                'akses' => isset($akses['akses']) ? 1 : 0,
                'tambah' => isset($akses['tambah']) ? 1 : 0,
                'edit' => isset($akses['edit']) ? 1 : 0,
                'hapus' => isset($akses['hapus']) ? 1 : 0,
                'lihat' => isset($akses['lihat']) ? 1 : 0
            ]);
        }

        echo json_encode(['status' => 'success', 'message' => 'Akses berhasil disimpan!']);
    }



    public function add_menu() {
        $data = [
            'nama_menu' => $this->input->post('nama_menu'),
            'url'  => $this->input->post('url')
        ];
        $this->role->add_menu($data);
        redirect('role');
    }

    // Untuk assign 1-per-1 (toggle switch akses utama)
    public function update_menu_access() {
        $id_role = $this->input->post('id_roles');
        $id_menu = $this->input->post('id_menu');
        $akses   = $this->input->post('akses');

        if (!$id_role || !$id_menu) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap!']);
            return;
        }

        $cek = $this->db->get_where('role_menus', [
            'id_roles' => $id_role,
            'id_menu' => $id_menu
        ])->row_array();

        if ($cek) {
            $this->db->where(['id_roles' => $id_role, 'id_menu' => $id_menu])
            ->update('role_menus', ['akses' => $akses]);
        } else {
            $this->db->insert('role_menus', [
                'id_roles' => $id_role,
                'id_menu' => $id_menu,
                'akses'   => $akses,
                'tambah'  => 0,
                'edit'    => 0,
                'hapus'   => 0,
                'lihat'   => 0
            ]);
        }

        echo json_encode(['status' => 'success', 'message' => 'Akses berhasil diperbarui!']);
    }

    // Untuk toggle permission tambah/edit/hapus
    public function update_permission() {
        $id_role = $this->input->post('id_roles');
        $id_menu = $this->input->post('id_menu');
        $type    = $this->input->post('type');
        $status  = $this->input->post('status');

        if (!$id_role || !$id_menu || !$type) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap!']);
            return;
        }

        $cek = $this->db->get_where('role_menus', [
            'id_roles' => $id_role,
            'id_menu' => $id_menu
        ])->row_array();

        if ($cek) {
            $this->db->where(['id_roles' => $id_role, 'id_menu' => $id_menu])
            ->update('role_menus', [$type => $status]);
        } else {
            $this->db->insert('role_menu_permission', [
                'id_roles' => $id_role,
                'id_menu' => $id_menu,
                'akses'   => 1, //otomatis aktifkan akses utama
                'tambah'  => ($type == 'tambah') ? $status : 0,
                'edit'    => ($type == 'edit') ? $status : 0,
                'hapus'   => ($type == 'hapus') ? $status : 0,
                'lihat'   => ($type == 'lihat') ? $status : 0
            ]);
        }

        echo json_encode(['status' => 'success', 'message' => 'Permission berhasil diperbarui!']);
    }

    // Untuk assign checkbox secara massal via modal
    public function assign_menu() {
        $id_role = $this->input->post('id_roles');
        $permissions = $this->input->post('permissions');

        if (empty($id_role) || empty($permissions)) {
            $this->session->set_flashdata('error', 'Harap pilih role dan minimal satu menu!');
            redirect('role');
        }

        // Hapus semua akses sebelumnya
        $this->db->where('id_roles', $id_role)->delete('role_menus');

        // Tambahkan yang baru
        $data = [];
        foreach ($permissions as $id_menu => $akses) {
            $data[] = [
                'id_roles' => $id_role,
                'id_menu' => $id_menu,
                'akses'   => isset($akses['akses']) ? 1 : 0,
                'tambah'  => isset($akses['tambah']) ? 1 : 0,
                'edit'    => isset($akses['edit']) ? 1 : 0,
                'hapus'   => isset($akses['hapus']) ? 1 : 0,
                'lihat'   => isset($akses['lihat']) ? 1 : 0
            ];
        }

        $this->db->insert_batch('role_menu_permission', $data);
        $this->session->set_flashdata('success', 'Menu berhasil diassign ke role!');
        redirect('role');
    }

    public function toggleStatus($id_menu) {
        $this->role->toggleMenuStatus($id_menu);
        redirect('role');
    }


    public function get_permission_json() {
        $id_role        = $this->input->post('id_roles');
        $permissions    = $this->role->get_permission_by_role($id_role);
        echo json_encode($permissions);
    }

}
