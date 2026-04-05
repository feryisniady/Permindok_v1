<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model {

	var $table = "menus";
	var $column_order = array(null, 'menu_name', 'menu_url', 'menu_icon');
	var $column_search = array('menu_name', 'menu_url', 'menu_icon');
	var $order = array('id_menu' => 'desc');

	public function __construct() {
		parent::__construct();
		$this->load->database();
	}

	private function _get_datatables_query() {
		$this->db->from($this->table);

		$i = 0;
		if (!empty($_POST['search']['value'])) {
			foreach ($this->column_search as $item) {
				if ($i === 0) {
					$this->db->like($item, $_POST['search']['value']);
				} else {
					$this->db->or_like($item, $_POST['search']['value']);
				}
				$i++;
			}
		}

		if (!empty($_POST['order'])) {
			$this->db->order_by(
				$this->column_order[$_POST['order']['0']['column']],
				$_POST['order']['0']['dir']
			);
		} else if (isset($this->order)) {
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	public function get_datatables() {
		$this->_get_datatables_query();
		if ($_POST['length'] != -1) {
			$this->db->limit($_POST['length'], $_POST['start']);
		}
		return $this->db->get()->result();
	}

	public function count_filtered() {
		$this->_get_datatables_query();
		return $this->db->get()->num_rows();
	}

	public function count_all() {
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function insert($data) {
		return $this->db->insert($this->table, $data);
	}

	public function get_by_id($id) {
		return $this->db->get_where($this->table, ['id_menu' => $id])->row_array();
	}

	public function update($id, $data) {
		$this->db->where('id_menu', $id);
		return $this->db->update($this->table, $data);
	}

	public function delete($id) {
		return $this->db->delete($this->table, ['id_menu' => $id]);
	}
}
