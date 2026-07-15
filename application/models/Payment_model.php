<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model {

    private $table = 'payments';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Insert pembayaran baru (dipanggil dari Checkout.php)
    public function create($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    // Generate nomor Virtual Account / kode unik
    public function generateVA($method) {
        $prefix = [
            'ewallet'      => '088',
            'transfer_bank'=> '088',
            'bank'         => '088',
        ];
        $p = isset($prefix[$method]) ? $prefix[$method] : '088';
        return $p . rand(1000000000, 9999999999);
    }

    // Simpan data pembayaran (alias create, untuk kompatibilitas)
    public function simpan($data) {
        return $this->db->insert($this->table, $data);
    }

    // Ambil pembayaran berdasarkan order_id (kembalikan array untuk kompatibilitas)
    public function get_by_order($order_id) {
        return $this->db->get_where($this->table, ['order_id' => $order_id])->row_array();
    }

    // Ambil pembayaran berdasarkan order_id (kembalikan objek)
    public function getByOrder($order_id) {
        return $this->db->where('order_id', $order_id)->get($this->table)->row();
    }

    // Ambil pembayaran berdasarkan ID (untuk admin)
    public function getById($id) {
        $this->db->select('p.*, o.customer_name, o.total as order_total, t.table_no, o.status as order_status');
        $this->db->from('payments p');
        $this->db->join('orders o', 'o.order_id = p.order_id');
        $this->db->join('tables t', 't.table_id = o.table_id', 'left');
        $this->db->where('p.payment_id', $id);
        return $this->db->get()->row();
    }

    // Ambil semua pembayaran (untuk admin)
    public function get_all() {
        return $this->db->order_by('created_at', 'DESC')
                        ->get($this->table)->result_array();
    }

    // Ambil semua pembayaran dengan filter status (untuk admin)
    public function getAll($status = null) {
        $this->db->select('p.*, o.customer_name, o.total as order_total, t.table_no');
        $this->db->from('payments p');
        $this->db->join('orders o', 'o.order_id = p.order_id');
        $this->db->join('tables t', 't.table_id = o.table_id', 'left');
        if ($status) $this->db->where('p.status', $status);
        $this->db->order_by('p.created_at', 'DESC');
        return $this->db->get()->result();
    }

    // Update status pembayaran
    public function update_status($order_id, $status) {
        return $this->db->where('order_id', $order_id)
                        ->update($this->table, ['status' => $status]);
    }

    // Konfirmasi pembayaran oleh admin/kasir
    public function confirm($payment_id, $confirmed_by) {
        return $this->db->where('payment_id', $payment_id)->update($this->table, [
            'status'       => 'success',
            'confirmed_by' => $confirmed_by,
            'paid_at'      => date('Y-m-d H:i:s'),
        ]);
    }

    // Tolak pembayaran oleh admin/kasir
    public function reject($payment_id) {
        return $this->db->where('payment_id', $payment_id)->update($this->table, ['status' => 'failed']);
    }
}