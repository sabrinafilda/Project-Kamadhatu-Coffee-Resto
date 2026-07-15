<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends Admin_Controller {

    public function __construct() { parent::__construct(); $this->load->model('Order_model'); }

    public function index() {
        $from = $this->input->get('from') ?: date('Y-m-01');
        $to   = $this->input->get('to')   ?: date('Y-m-d');

        $this->db->select('o.order_id, o.customer_name, t.table_no, o.total, o.status, o.created_at, p.method, p.status as pay_status');
        $this->db->from('orders o');
        $this->db->join('tables t', 't.table_id = o.table_id', 'left');
        $this->db->join('payments p', 'p.order_id = o.order_id', 'left');
        $this->db->where('DATE(o.created_at) >=', $from);
        $this->db->where('DATE(o.created_at) <=', $to);
        $this->db->order_by('o.created_at', 'DESC');
        $orders = $this->db->get()->result();

        $revenue = array_sum(array_map(
            fn($o) => $o->pay_status === 'success' ? $o->total : 0, $orders
        ));

        $this->render('admin/reports', compact('orders','from','to','revenue'));
    }

    public function export() {
        $from = $this->input->get('from') ?: date('Y-m-01');
        $to   = $this->input->get('to')   ?: date('Y-m-d');

        $this->db->select('o.order_id, o.customer_name, t.table_no, o.total, o.status, o.created_at, p.method');
        $this->db->from('orders o');
        $this->db->join('tables t', 't.table_id = o.table_id', 'left');
        $this->db->join('payments p', 'p.order_id = o.order_id', 'left');
        $this->db->where('DATE(o.created_at) >=', $from);
        $this->db->where('DATE(o.created_at) <=', $to);
        $orders = $this->db->get()->result();

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="laporan_'.$from.'_'.$to.'.csv"');
        $out = fopen('php://output','w');
        fputcsv($out, ['ID','Nama','Meja','Total','Status','Metode','Waktu']);
        foreach ($orders as $o) {
            fputcsv($out, [$o->order_id, $o->customer_name, $o->table_no, $o->total, $o->status, $o->method, $o->created_at]);
        }
        fclose($out);
    }
}