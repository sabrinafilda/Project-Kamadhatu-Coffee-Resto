<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Cart extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Menu_model');
    }
    public function index() {
        $cart  = $this->_getCart();
        $total = $this->_calcTotal($cart);
        $this->render('customer/cart', [
            'cart'          => $cart,
            'subtotal'      => $total['subtotal'],
            'tax'           => $total['tax'],
            'total'         => $total['total'],
            'table_no'      => $this->session->userdata('table_no'),
            'customer_name' => $this->session->userdata('customer_name'),
        ]);
    }
    public function add() {
        $menu_id = (int)$this->input->post('menu_id');
        $qty     = max(1, (int)$this->input->post('qty'));
        $menu    = $this->Menu_model->getById($menu_id);
        if (!$menu) { $this->json(['error' => 'Menu tidak ditemukan'], 404); return; }
        $final_price = $menu->discount_pct ? $menu->price * (1 - $menu->discount_pct / 100) : $menu->price;
        $cart = $this->_getCart();
        if (isset($cart[$menu_id])) {
            $cart[$menu_id]['qty'] += $qty;
        } else {
            $cart[$menu_id] = ['menu_id' => $menu_id, 'name' => $menu->name, 'price' => $final_price, 'qty' => $qty, 'photo' => $menu->photo];
        }
        $this->session->set_userdata('cart', $cart);
        $total = $this->_calcTotal($cart);
        $this->json(['success' => true, 'cart_count' => array_sum(array_column($cart,'qty')), 'total' => $total]);
    }
    public function update() {
        $menu_id = (int)$this->input->post('menu_id');
        $qty     = (int)$this->input->post('qty');
        $cart    = $this->_getCart();
        if ($qty <= 0) { unset($cart[$menu_id]); } else { if (isset($cart[$menu_id])) $cart[$menu_id]['qty'] = $qty; }
        $this->session->set_userdata('cart', $cart);
        $total = $this->_calcTotal($cart);
        $this->json(['success' => true, 'total' => $total, 'cart_count' => array_sum(array_column($cart,'qty'))]);
    }
    public function remove($menu_id) {
        $cart = $this->_getCart();
        unset($cart[$menu_id]);
        $this->session->set_userdata('cart', $cart);
        redirect('cart');
    }
    public function clear() {
        $this->session->unset_userdata('cart');
        redirect('menu');
    }
    private function _getCart() { return $this->session->userdata('cart') ?? []; }
    private function _calcTotal($cart) {
        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
        $tax      = round($subtotal * 0.11);
        return ['subtotal' => $subtotal, 'tax' => $tax, 'total' => $subtotal + $tax];
    }
}
