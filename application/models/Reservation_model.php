<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reservation_model extends CI_Model {

    protected $table = 'reservations';

    public function __construct()
    {
        parent::__construct();
    }

    // Get all reservations
    public function get_all()
    {
        return $this->db->get($this->table)->result();
    }

    // Get reservation by ID
    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    // Get reservations by customer
    public function get_by_customer($customer_id)
    {
        return $this->db->get_where($this->table, ['customer_id' => $customer_id])->result();
    }

    // Create reservation
    public function create($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Insert (alias create)
    public function insert($data)
    {
        return $this->create($data);
    }

    // Update reservation
    public function update($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update($this->table, $data);
    }

    // Delete reservation
    public function delete($id)
    {
        return $this->db->delete($this->table, ['id' => $id]);
    }

    // Get by status
    public function get_by_status($status)
    {
        return $this->db->get_where($this->table, ['status' => $status])->result();
    }
}