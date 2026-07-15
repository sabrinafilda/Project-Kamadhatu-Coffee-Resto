<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Checkout extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model(['Order_model', 'Payment_model']);
    }
    public function index() {
        // CEK MEJA & NAMA CUSTOMER
        if (!$this->session->userdata('table_id') || !$this->session->userdata('customer_name')) {
            $this->session->set_flashdata('error', 'Sesi Anda telah berakhir, silakan mulai ulang.');
            redirect('customer/home');
            return;
        }
        $cart = $this->session->userdata('cart') ?? [];
        if (empty($cart)) {
            redirect('menu');
            return;
        }
        $subtotal = array_sum(array_map(function($i) {
            return $i['price'] * $i['qty'];
        }, $cart));
        $tax   = 0;
        $total = $subtotal;
        $this->render('customer/checkout', [
            'cart'          => $cart,
            'subtotal'      => $subtotal,
            'tax'           => $tax,
            'total'         => $total,
            'table_no'      => $this->session->userdata('table_no'),
            'customer_name' => $this->session->userdata('customer_name'),
        ]);
    }
    public function process() {
        // CEK MEJA & NAMA CUSTOMER
        if (!$this->session->userdata('table_id') || !$this->session->userdata('customer_name')) {
            $this->session->set_flashdata('error', 'Sesi Anda telah berakhir, silakan mulai ulang.');
            redirect('customer/home');
            return;
        }
        $cart = $this->session->userdata('cart') ?? [];
        if (empty($cart)) {
            redirect('menu');
            return;
        }
        $method   = $this->input->post('payment_method');
        $provider = $this->input->post('provider_pembayaran');
        // Validasi metode
        $valid_metode = ['ewallet', 'transfer_bank'];
        if (!in_array($method, $valid_metode)) {
            $this->session->set_flashdata('error', 'Pilih metode pembayaran yang valid.');
            redirect('checkout');
            return;
        }
        // Validasi provider
        $valid_ewallet = ['DANA', 'GoPay', 'OVO', 'ShopeePay'];
        $valid_bank    = ['BCA', 'Mandiri', 'BNI', 'BRI', 'SeaBank'];
        $valid_provider = ($method === 'ewallet')
            ? $valid_ewallet
            : $valid_bank;
        if (!in_array($provider, $valid_provider)) {
            $this->session->set_flashdata('error', 'Pilih penyedia pembayaran yang valid.');
            redirect('checkout');
            return;
        }
        // Hitung total TANPA PAJAK
        $subtotal = array_sum(array_map(function($i) {
            return $i['price'] * $i['qty'];
        }, $cart));
        $tax   = 0;
        $total = $subtotal;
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
        // Simpan item pesanan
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
        // Generate pembayaran
        $va = $this->Payment_model->generateVA($method);
        $this->Payment_model->create([
            'order_id'   => $order_id,
            'method'     => $method,
            'provider'   => $provider,
            'va_number'  => $va,
            'amount'     => $total,
            'status'     => 'pending',
            'expired_at' => date('Y-m-d H:i:s', strtotime('+15 minutes')),
        ]);
        $this->session->unset_userdata('cart');
        $this->session->set_userdata('last_order_id', $order_id);
        redirect('payment/' . $order_id);
    }
}