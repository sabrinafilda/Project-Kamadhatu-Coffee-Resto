<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payments extends Admin_Controller {

    public function __construct() { parent::__construct(); $this->load->model(['Payment_model','Order_model']); }

    public function index() {
        $status = $this->input->get('status');
        $this->render('admin/payments', ['payments' => $this->Payment_model->getAll($status)]);
    }

    public function confirm($payment_id) {
        $this->requireRole('superadmin','kasir');
        $payment = $this->Payment_model->getById($payment_id);
        if (!$payment) show_404();
        $this->Payment_model->confirm($payment_id, $this->current_user->user_id);
        $this->Order_model->updateStatus($payment->order_id, 'diproses');
        $this->json(['success' => true]);
    }

    public function reject($payment_id) {
        $this->requireRole('superadmin','kasir');
        $this->Payment_model->reject($payment_id);
        $this->json(['success' => true]);
    }
}