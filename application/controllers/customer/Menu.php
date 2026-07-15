<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Menu_model','Category_model', 'Order_model', 'Payment_model']);
    }

    public function index() {

    // CEK QR MEJA
        if (!$this->session->userdata('table_id')) {
            redirect('customer/home');
        }
        
        $category_id = $this->input->get('category');
        $search      = $this->input->get('q');
        $menus       = $this->Menu_model->getAll($category_id, $search);
        $categories  = $this->Category_model->getAll();

        foreach ($menus as &$m) {
            $m->final_price = $m->discount_pct ? $m->price * (1 - $m->discount_pct / 100) : $m->price;
        }

        // Ambil data order aktif untuk banner
        $last_order_id = $this->session->userdata('last_order_id');
        $active_order = null;
        $active_payment = null;
        if ($last_order_id) {
            $active_order = $this->Order_model->getById($last_order_id);
            if ($active_order && !in_array($active_order->status, ['selesai', 'dibatalkan'])) {
                $active_payment = $this->Payment_model->getByOrder($last_order_id);
            }
        }

        $this->render('customer/menu', [
            'menus'           => $menus,
            'categories'      => $categories,
            'active_category' => $category_id,
            'search'          => $search,
            'cart_count'      => $this->_cartCount(),
            'table_no'        => $this->session->userdata('table_no'),
            'customer_name'   => $this->session->userdata('customer_name'),
            'active_order'    => $active_order,
            'active_payment'  => $active_payment,
        ]);
    }

    private function _cartCount() {
        $cart = $this->session->userdata('cart') ?? [];
        return array_sum(array_column($cart, 'qty'));
    }
}
