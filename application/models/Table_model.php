<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Table_model extends CI_Model {
    public function getAll() {
    return $this->db->where('is_active', 1)->order_by('(table_no + 0)', 'ASC', FALSE)->get('tables')->result();
    }
    public function getByToken($token) {
        return $this->db->where('qr_token', $token)->where('is_active', 1)->get('tables')->row();
    }
    public function getById($id) {
        return $this->db->where('table_id', $id)->get('tables')->row();
    }
    public function regenerateToken($id) {
        $token = md5('table_' . $id . '_' . time());
        $this->db->where('table_id', $id)->update('tables', ['qr_token' => $token]);
        return $token;
    }
}
