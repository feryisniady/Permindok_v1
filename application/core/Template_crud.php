<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Template_crud extends MY_Controller {

    protected $table;
    protected $pk;
    protected $title;
    /**
     * columns:
     * 'field' => [
     *   'label' => 'Nama Label',
     *   'type'  => 'text|number|textarea|select|date|file|relasi',
     *   'required' => true|false,
     *   'options'  => ['Aktif','Nonaktif'] // untuk select statis
     *   'table'    => 'mcsp_area', // untuk relasi
     *   'key'      => 'id_area',
     *   'value'    => 'nama_area',
     *   'accept'   => 'pdf,doc,docx,png,jpg' // untuk file
     * ]
     */
    protected $columns = [];
    protected $db_conn;

    public function __construct() {
        parent::__construct();

        // Auto-load koneksi sesuai modul dari segment(1), fallback 'mcsp'
        $this->load->model('Db_config_model');
        $module = $this->uri->segment(1) ?: 'mcsp';
        $cfg = $this->Db_config_model->get_db_config($module);
        if (!$cfg) show_error("Konfigurasi DB untuk modul '$module' tidak ditemukan.");

        $this->db_conn = $this->load->database([
            'hostname' => $cfg->hostname,
            'username' => $cfg->username,
            'password' => $cfg->password,
            'database' => $cfg->database,
            'dbdriver' => 'mysqli',
            'pconnect' => FALSE,
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
        ], TRUE);

        $this->load->model('Admin_model', 'admin');
        $this->load->library('Datatables_custom');
        $this->load->library('Crud_helper'); // helper relasi + upload + keamanan sederhana

        // cek_login();
    }

    public function index() {
        $data = [
            'title'   => $this->title ?? 'Template CRUD',
            'columns' => $this->columns,
            'table'   => $this->table,
            'pk'      => $this->pk
        ];
        $this->template->load('mcsp/tmpl/layout', 'template_crud/auto_view', $data);
    }

    public function ajax_list() {
        // Ambil field real untuk select (abaikan field file agar tidak ditampilkan sebagai path panjang jika ingin)
        $fields = array_keys($this->columns);

        $config = [
            'table'         => $this->table,
            'select'        => implode(',', $fields),
            'column_order'  => $fields,
            'column_search' => $fields,
            'order'         => [$this->pk => 'DESC'],
            'database'      => $this->db_conn
        ];
        $this->datatables_custom->initialize($config);

        $list = $this->datatables_custom->get_data();
        $data = [];
        $no   = $_POST['start'];

        foreach ($list as $row) {
            $no++;
            $aksi = '
            <button class="btn btn-sm btn-info edit" data-id="'.$row->{$this->pk}.'">
            <i class="fa fa-edit"></i>
            </button>
            <button class="btn btn-sm btn-danger hapus" data-id="'.$row->{$this->pk}.'">
            <i class="fa fa-trash"></i>
            </button>
            ';

            $row_data = ['no' => $no];
            foreach ($this->columns as $f => $meta) {
                $val = $row->{$f};
                // Render label relasi untuk table
                if (($meta['type'] ?? '') === 'relasi' && !empty($meta['table'])) {
                    $val = $this->crud_helper->relasi_label($this->db_conn, $meta['table'], $meta['key'], $meta['value'], $val);
                }
                // Render status badge opsional
                if ($f === 'status') {
                    $val = ($row->status === 'Aktif')
                    ? '<span class="badge badge-success">Aktif</span>'
                    : '<span class="badge badge-danger">Nonaktif</span>';
                }
                $row_data[$f] = $val;
            }
            $row_data['aksi'] = $aksi;
            $data[] = $row_data;
        }

        echo json_encode([
            'draw'            => $_POST['draw'],
            'recordsTotal'    => $this->datatables_custom->count_all(),
            'recordsFiltered' => $this->datatables_custom->count_filtered(),
            'data'            => $data
        ]);
    }

    public function get($id) {
        $data = $this->admin->get($this->table, [$this->pk => $id], true, $this->db_conn);
        echo json_encode($data);
    }

    public function simpan() {
        $post = $this->input->post();
        $id   = $post[$this->pk] ?? null;
        unset($post[$this->pk]);

        // Validasi required & numeric
        foreach ($this->columns as $name => $meta) {
            if (!empty($meta['required']) && empty($post[$name]) && ($meta['type'] ?? '') !== 'file') {
                echo json_encode(['status' => false, 'message' => "Kolom <b>{$meta['label']}</b> wajib diisi!"]);
                return;
            }
            if (($meta['type'] ?? '') === 'number' && isset($post[$name]) && $post[$name] !== '' && !is_numeric($post[$name])) {
                echo json_encode(['status' => false, 'message' => "Kolom <b>{$meta['label']}</b> harus berupa angka!"]);
                return;
            }
        }

        // Upload file fields (jika ada)
        foreach ($this->columns as $name => $meta) {
            if (($meta['type'] ?? '') === 'file') {
                $path = $this->crud_helper->handle_upload($name, $meta['accept'] ?? 'pdf,doc,docx,jpg,png', FCPATH.'dist/uploads/'.$this->table.'/');
                if ($path === false && isset($_FILES[$name]) && $_FILES[$name]['error'] !== 4) {
                    echo json_encode(['status' => false, 'message' => "Upload <b>{$meta['label']}</b> gagal / format tidak diizinkan."]);
                    return;
                }
                if ($path) $post[$name] = str_replace(FCPATH, '', $path); // simpan relative path
            }
        }

        // Simpan
        if ($id) {
            $this->admin->update($this->table, $this->pk, $id, $post, $this->db_conn);
            $this->crud_helper->log_activity($this->db_conn, $this->table, 'update', $id, $post);
            $msg = "Data berhasil diperbarui.";
        } else {
            $this->admin->insert($this->table, $post, false, $this->db_conn);
            $ins_id = $this->db_conn->insert_id();
            $this->crud_helper->log_activity($this->db_conn, $this->table, 'insert', $ins_id, $post);
            $msg = "Data berhasil disimpan.";
        }

        echo json_encode(['status' => true, 'message' => $msg]);
    }

    public function hapus($id) {
        // Optional: hapus file terkait (bila ada field file)
        $row = $this->admin->get($this->table, [$this->pk => $id], true, $this->db_conn);
        if ($row) {
            foreach ($this->columns as $name => $meta) {
                if (($meta['type'] ?? '') === 'file' && !empty($row[$name])) {
                    @unlink(FCPATH . $row[$name]);
                }
            }
        }
        $this->admin->delete($this->table, $this->pk, $id, $this->db_conn);
        $this->crud_helper->log_activity($this->db_conn, $this->table, 'delete', $id, $row ?: []);
        echo json_encode(['status' => true, 'message' => 'Data berhasil dihapus.']);
    }
}
