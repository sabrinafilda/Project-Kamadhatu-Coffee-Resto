<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ============================================================
// CONTROLLER: customer/Menu
// ============================================================
class Menu extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Menu_model','Category_model']);
    }

    public function index() {
        $category_id = $this->input->get('category');
        $search      = $this->input->get('q');
        $menus       = $this->Menu_model->getAll($category_id, $search);
        $categories  = $this->Category_model->getAll();

        // Hitung final price setelah diskon
        foreach ($menus as &$m) {
            $m->final_price = $m->discount_pct
                ? $m->price * (1 - $m->discount_pct / 100)
                : $m->price;
        }

        $this->render('customer/menu', [
            'menus'          => $menus,
            'categories'     => $categories,
            'active_category'=> $category_id,
            'search'         => $search,
            'cart_count'     => $this->_cartCount(),
            'table_no'       => $this->session->userdata('table_no'),
            'customer_name'  => $this->session->userdata('customer_name'),
        ]);
    }

    private function _cartCount() {
        $cart = $this->session->userdata('cart') ?? [];
        return array_sum(array_column($cart, 'qty'));
    }
}

// ============================================================
// CONTROLLER: customer/Cart
// ============================================================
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

        $final_price = $menu->discount_pct
            ? $menu->price * (1 - $menu->discount_pct / 100)
            : $menu->price;

        $cart = $this->_getCart();
        if (isset($cart[$menu_id])) {
            $cart[$menu_id]['qty'] += $qty;
        } else {
            $cart[$menu_id] = [
                'menu_id'   => $menu_id,
                'name'      => $menu->name,
                'price'     => $final_price,
                'qty'       => $qty,
                'photo'     => $menu->photo,
            ];
        }
        $this->session->set_userdata('cart', $cart);
        $total = $this->_calcTotal($cart);
        $this->json(['success' => true, 'cart_count' => array_sum(array_column($cart,'qty')), 'total' => $total]);
    }

    public function update() {
        $menu_id = (int)$this->input->post('menu_id');
        $qty     = (int)$this->input->post('qty');
        $cart    = $this->_getCart();
        if ($qty <= 0) {
            unset($cart[$menu_id]);
        } else {
            if (isset($cart[$menu_id])) $cart[$menu_id]['qty'] = $qty;
        }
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

    private function _getCart()   { return $this->session->userdata('cart') ?? []; }

    private function _calcTotal($cart) {
        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
        $tax      = round($subtotal * 0.11);
        return ['subtotal' => $subtotal, 'tax' => $tax, 'total' => $subtotal + $tax];
    }
}

// ============================================================
// CONTROLLER: customer/Checkout
// ============================================================
class Checkout extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Order_model','Payment_model']);
    }

    public function index() {
        $cart = $this->session->userdata('cart') ?? [];
        if (empty($cart)) { redirect('menu'); }
        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
        $tax      = round($subtotal * 0.11);
        $this->render('customer/checkout', [
            'cart'          => $cart,
            'subtotal'      => $subtotal,
            'tax'           => $tax,
            'total'         => $subtotal + $tax,
            'table_no'      => $this->session->userdata('table_no'),
            'customer_name' => $this->session->userdata('customer_name'),
        ]);
    }

    public function process() {
        $cart   = $this->session->userdata('cart') ?? [];
        if (empty($cart)) { redirect('menu'); }
        $method = $this->input->post('payment_method');
        if (!in_array($method, ['ewallet','transfer_bank'])) { redirect('checkout'); }

        $subtotal = array_sum(array_map(fn($i) => $i['price'] * $i['qty'], $cart));
        $tax      = round($subtotal * 0.11);
        $total    = $subtotal + $tax;

        // Buat order
        $order_id = $this->Order_model->create([
            'table_id'      => $this->session->userdata('table_id'),
            'customer_name' => $this->session->userdata('customer_name'),
            'subtotal'      => $subtotal,
            'tax_amount'    => $tax,
            'total'         => $total,
            'status'        => 'diterima',
            'lang'          => $this->session->userdata('lang') ?? 'id',
        ]);

        // Insert items
        $items = [];
        foreach ($cart as $item) {
            $items[] = [
                'order_id' => $order_id,
                'menu_id'  => $item['menu_id'],
                'name'     => $item['name'],
                'price'    => $item['price'],
                'qty'      => $item['qty'],
                'subtotal' => $item['price'] * $item['qty'],
            ];
        }
        $this->Order_model->insertItems($items);

        // Buat payment
        $va = $this->Payment_model->generateVA($method);
        $this->Payment_model->create([
            'order_id'   => $order_id,
            'method'     => $method,
            'provider'   => $method === 'ewallet' ? 'DANA' : 'BCA',
            'va_number'  => $va,
            'amount'     => $total,
            'status'     => 'pending',
            'expired_at' => date('Y-m-d H:i:s', strtotime('+15 minutes')),
        ]);

        // Kosongkan cart
        $this->session->unset_userdata('cart');
        redirect("payment/{$order_id}");
    }
}

// ============================================================
// CONTROLLER: customer/Payment
// ============================================================
class Payment extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Order_model','Payment_model']);
    }

    public function index($order_id) {
        $order   = $this->Order_model->getWithItems($order_id);
        $payment = $this->Payment_model->getByOrder($order_id);
        if (!$order || !$payment) show_404();

        $this->render('customer/payment', [
            'order'   => $order,
            'payment' => $payment,
            'expired' => strtotime($payment->expired_at) - time(),
        ]);
    }

    // Polling status (AJAX)
    public function verify($order_id) {
        $payment = $this->Payment_model->getByOrder($order_id);
        $this->json(['status' => $payment->status ?? 'pending']);
    }

    public function status($order_id) {
        $order   = $this->Order_model->getWithItems($order_id);
        $payment = $this->Payment_model->getByOrder($order_id);
        if (!$order) show_404();
        $this->render('customer/payment_status', ['order' => $order, 'payment' => $payment]);
    }
}

// ============================================================
// CONTROLLER: customer/Reservation
// ============================================================
class Reservation extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Reservation_model','Table_model']);
    }

    public function index() {
        $tables = $this->Table_model->getAll();
        $this->render('customer/reservation', ['tables' => $tables]);
    }

    public function store() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('customer_name','Nama','required|trim');
        $this->form_validation->set_rules('res_date','Tanggal','required');
        $this->form_validation->set_rules('res_time','Jam','required');
        $this->form_validation->set_rules('guests','Jumlah Tamu','required|integer|greater_than[0]');

        if (!$this->form_validation->run()) {
            $this->index();
            return;
        }

        $id = $this->Reservation_model->create([
            'table_id'       => $this->input->post('table_id') ?: null,
            'customer_name'  => $this->input->post('customer_name'),
            'customer_phone' => $this->input->post('customer_phone'),
            'res_date'       => $this->input->post('res_date'),
            'res_time'       => $this->input->post('res_time'),
            'guests'         => $this->input->post('guests'),
            'notes'          => $this->input->post('notes'),
            'status'         => 'pending',
        ]);
        $this->session->set_flashdata('res_success', 'KMD-' . str_pad($id, 5, '0', STR_PAD_LEFT));
        redirect('reservation');
    }
}
