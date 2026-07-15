<?php
// ============================================================
// MODEL: Menu_model
// ============================================================
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model {

    public function getAll($category_id = null, $search = null) {
        $this->db->select('m.*, c.name as category_name, p.discount_pct, p.title as promo_title');
        $this->db->from('menus m');
        $this->db->join('categories c', 'c.category_id = m.category_id', 'left');
        $this->db->join('promotions p', 'p.promo_id = m.promo_id AND p.is_active = 1', 'left');
        $this->db->where('m.is_active', 1);
        if ($category_id) $this->db->where('m.category_id', $category_id);
        if ($search)      $this->db->like('m.name', $search);
        $this->db->order_by('c.sort_order, m.name');
        return $this->db->get()->result();
    }

    public function getById($id) {
        $this->db->select('m.*, c.name as category_name, p.discount_pct, p.title as promo_title');
        $this->db->from('menus m');
        $this->db->join('categories c', 'c.category_id = m.category_id', 'left');
        $this->db->join('promotions p', 'p.promo_id = m.promo_id', 'left');
        $this->db->where('m.menu_id', $id);
        return $this->db->get()->row();
    }

    public function getAllAdmin() {
        $this->db->select('m.*, c.name as category_name, p.title as promo_title');
        $this->db->from('menus m');
        $this->db->join('categories c', 'c.category_id = m.category_id', 'left');
        $this->db->join('promotions p', 'p.promo_id = m.promo_id', 'left');
        $this->db->order_by('m.menu_id', 'DESC');
        return $this->db->get()->result();
    }

    public function insert($data)      { return $this->db->insert('menus', $data); }
    public function update($id, $data) { return $this->db->where('menu_id', $id)->update('menus', $data); }
    public function delete($id)        { return $this->db->where('menu_id', $id)->delete('menus'); }

    public function toggle($id) {
        $menu = $this->db->where('menu_id', $id)->get('menus')->row();
        return $this->db->where('menu_id', $id)->update('menus', ['is_active' => !$menu->is_active]);
    }

    public function getFinalPrice($menu) {
        if ($menu->discount_pct > 0) {
            return $menu->price * (1 - $menu->discount_pct / 100);
        }
        return $menu->price;
    }
}
