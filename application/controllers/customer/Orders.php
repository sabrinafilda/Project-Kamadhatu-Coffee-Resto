<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orders extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->model('Order_model');
        $this->load->helper('url');
    }

    /**
     * Detail pesanan customer
     * URL: /customer/orders/6
     */
    public function index($order_id = null)
    {
        if (!$order_id) {
            show_404();
        }

        $order = $this->Order_model->getWithItems($order_id);

        if (!$order) {
            show_error('Pesanan tidak ditemukan untuk Order ID: ' . $order_id);
        }

        $data['order'] = $order;

        $this->load->view('customer/orders', $data);
    }
}