<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Promo_model extends CI_Model {

    protected $table = 'promotions';

    public function __construct()
    {
        parent::__construct();
    }

    public function getAll($activeOnly = false)
    {
        if ($activeOnly) {
            $this->db->where('is_active', 1);
        }

        return $this->db
            ->order_by('promo_id', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function getById($id)
    {
        return $this->db
            ->where('promo_id', $id)
            ->get($this->table)
            ->row();
    }

    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data)
    {
        return $this->db
            ->where('promo_id', $id)
            ->update($this->table, $data);
    }

    public function delete($id)
    {
        return $this->db
            ->where('promo_id', $id)
            ->delete($this->table);
    }
}