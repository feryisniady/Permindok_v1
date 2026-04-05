<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Datatables_custom {

    protected $CI;
    protected $db_target; // koneksi database dinamis
    protected $table;
    protected $select = '*';
    protected $join = [];
    protected $where = [];
    protected $like = [];
    protected $or_like = [];
    protected $order = [];
    protected $group_by = '';
    protected $column_order = [];
    protected $column_search = [];
    protected $default_order = [];
    protected $request;

    public function __construct() {
        $this->CI =& get_instance();
        $this->request = $_POST;
    }

    /**
     * Inisialisasi konfigurasi datatables
     * Bisa menerima parameter 'database' => $this->db_mcsp
     */
    public function initialize($config) {
        $this->table         = $config['table'];
        $this->select        = $config['select'] ?? '*';
        $this->join          = $config['join'] ?? [];
        $this->where         = $config['where'] ?? [];
        $this->like          = $config['like'] ?? [];
        $this->or_like       = $config['or_like'] ?? [];
        $this->group_by      = $config['group_by'] ?? '';
        $this->column_order  = $config['column_order'] ?? [];
        $this->column_search = $config['column_search'] ?? [];
        $this->default_order = $config['order'] ?? [];

        // koneksi database target
        $this->db_target = isset($config['database']) && $config['database'] instanceof CI_DB_query_builder
            ? $config['database']
            : $this->CI->db;
    }

    /**
     * Query builder utama
     */
    private function _get_query() {
        $db = $this->db_target;

        $db->select($this->select);
        $db->from($this->table);

        // JOIN
        foreach ($this->join as $join) {
            $db->join($join['table'], $join['on'], $join['type'] ?? 'left');
        }

        // WHERE
        if (!empty($this->where)) {
            $db->where($this->where);
        }

        // LIKE
        foreach ($this->like as $field => $value) {
            $db->like($field, $value);
        }

        // OR LIKE
        foreach ($this->or_like as $field => $value) {
            $db->or_like($field, $value);
        }

        // GROUP BY
        if (!empty($this->group_by)) {
            $db->group_by($this->group_by);
        }

        // GLOBAL SEARCH
        if (!empty($this->request['search']['value'])) {
            $db->group_start();
            foreach ($this->column_search as $i => $item) {
                if ($i === 0) {
                    $db->like($item, $this->request['search']['value']);
                } else {
                    $db->or_like($item, $this->request['search']['value']);
                }
            }
            $db->group_end();
        }

        // ORDER
        if (!empty($this->request['order'])) {
            $db->order_by(
                $this->column_order[$this->request['order'][0]['column']],
                $this->request['order'][0]['dir']
            );
        } elseif (!empty($this->default_order)) {
            foreach ($this->default_order as $key => $val) {
                $db->order_by($key, $val);
            }
        }
    }

    /**
     * Ambil data sesuai limit DataTables
     */
    public function get_data() {
        $this->_get_query();
        if ($this->request['length'] != -1) {
            $this->db_target->limit($this->request['length'], $this->request['start']);
        }
        return $this->db_target->get()->result();
    }

    /**
     * Hitung data hasil filter (setelah pencarian)
     */
    public function count_filtered() {
        $this->_get_query();
        return $this->db_target->get()->num_rows();
    }

    /**
     * Hitung semua data tabel
     */
    public function count_all() {
        $this->db_target->from($this->table);
        return $this->db_target->count_all_results();
    }

    // === Setter Tambahan ===
    public function set_where($where) {
        $this->where = array_merge($this->where, $where);
    }

    public function set_like($like) {
        $this->like = array_merge($this->like, $like);
    }

    public function set_or_like($or_like) {
        $this->or_like = array_merge($this->or_like, $or_like);
    }
}
?>
