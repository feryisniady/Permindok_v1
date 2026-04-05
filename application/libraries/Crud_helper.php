<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crud_helper {

    public function relasi_label($db, $table, $key, $value, $id) {
        if (!$id) return '';
        $row = $db->select($value)->where($key, $id)->get($table)->row_array();
        return $row[$value] ?? $id;
    }

    public function handle_upload($field, $accept_list = 'pdf,doc,docx,jpg,png', $target_dir = null) {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === 4) return null; // tidak upload
        if (!$target_dir) $target_dir = FCPATH.'dist/uploads/';

        if (!is_dir($target_dir)) @mkdir($target_dir, 0775, true);

        $allowed = array_map('strtolower', array_map('trim', explode(',', $accept_list)));
        $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) return false;

        $safeName = date('Ymd_His') . '_' . preg_replace('/[^a-zA-Z0-9\-_\.]/', '_', $_FILES[$field]['name']);
        $dest = rtrim($target_dir, '/').'/'.$safeName;

        if (move_uploaded_file($_FILES[$field]['tmp_name'], $dest)) {
            return $dest;
        }
        return false;
    }

    public function log_activity($db, $table, $action, $pk_value, $payload = []) {
        $CI =& get_instance();
        $login = $CI->session->userdata('login_session');
        $user_id = $login['user'] ?? null;
        $user_nama = $login['nama'] ?? null;

        $db->insert('log_activity', [
            'table_name' => $table,
            'action'     => $action,
            'primary_id' => (string)$pk_value,
            'payload'    => json_encode($payload),
            'user_id'    => $user_id,
            'user_nama'  => $user_nama,
            'ip_address' => $CI->input->ip_address(),
            'user_agent' => substr($CI->input->user_agent(), 0, 250),
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}
