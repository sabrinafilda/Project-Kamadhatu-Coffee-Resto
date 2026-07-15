<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends Admin_Controller {

    public function __construct() { parent::__construct(); $this->load->model('Order_model'); }

    public function index() {
        $status = $this->input->get('status');
        $this->render('admin/orders', ['orders' => $this->Order_model->getAll($status)]);
    }

    public function detail($id) {
        $order = $this->Order_model->getWithItems($id);
        if (!$order) show_404();
        $this->render('admin/order_detail', ['order' => $order]);
    }

    public function updateStatus($id) {
        $this->requireRole('superadmin','kasir','dapur');
        $status  = $this->input->post('status');
        $allowed = ['diterima','diproses','diantar','selesai','dibatalkan'];
        if (!in_array($status, $allowed)) { $this->json(['error' => 'Status tidak valid'], 400); return; }
        $this->Order_model->updateStatus($id, $status);
        $this->json(['success' => true, 'status' => $status]);
    }
}