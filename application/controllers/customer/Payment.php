<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Payment_model');
        $this->load->model('Order_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
    }

    // GET — tampilkan halaman instruksi pembayaran
    public function index($order_id = null) {
        if (!$order_id) redirect('/');

        $order   = $this->Order_model->getWithItems($order_id);
        $payment = $this->Payment_model->getByOrder($order_id);

        if (empty($order)) {
            $this->session->set_flashdata('error', 'Order tidak ditemukan.');
            redirect('/');
        }

        if (empty($payment)) {
            $this->session->set_flashdata('error', 'Data pembayaran tidak ditemukan.');
            redirect('menu');
        }

        $data['order']        = $order;
        $data['payment']      = $payment;
        $data['expired']      = strtotime($payment->expired_at) - time();
        $data['page_title']   = 'Pembayaran - Kamadhatu';
        $data['content_view'] = 'customer/payment';
        $data['lang']         = $this->session->userdata('lang') ?? 'id';
        $data['table_no']     = $this->session->userdata('table_no') ?? '';

        $this->render('customer/payment', $data);
    }

    // POST — proses pilihan pembayaran
    public function proses() {
        $order_id = $this->input->post('order_id');
        $metode   = $this->input->post('metode_pembayaran');
        $provider = $this->input->post('provider_pembayaran');

        $valid_ewallet = ['DANA', 'GoPay', 'OVO', 'ShopeePay'];
        $valid_bank    = ['BCA', 'Mandiri', 'BNI', 'BRI', 'SeaBank'];
        $valid_cpt     = ['CPT'];

        if (!in_array($metode, ['ewallet', 'bank', 'transfer_bank', 'cpt'])) {
            $this->session->set_flashdata('error', 'Metode pembayaran tidak valid.');
            redirect('payment/' . $order_id);
        }

        $db_metode = ($metode === 'bank' || $metode === 'transfer_bank')
            ? 'transfer_bank'
            : (($metode === 'cpt') ? 'cpt' : 'ewallet');

        $valid_provider = ($db_metode === 'ewallet')
            ? $valid_ewallet
            : (($db_metode === 'cpt') ? $valid_cpt : $valid_bank);

        if (!in_array($provider, $valid_provider)) {
            $this->session->set_flashdata('error', 'Provider pembayaran tidak valid.');
            redirect('payment/' . $order_id);
        }

        $existing = $this->Payment_model->getByOrder($order_id);

        if ($existing) {
            $this->db->where('order_id', $order_id)->update('payments', [
                'method'    => $db_metode,
                'provider'  => $provider,
                'va_number' => $this->Payment_model->generateVA($db_metode),
                'status'    => 'pending',
            ]);
        } else {
            $order = $this->Order_model->getById($order_id);

            $this->Payment_model->create([
                'order_id'   => $order_id,
                'method'     => $db_metode,
                'provider'   => $provider,
                'va_number'  => $this->Payment_model->generateVA($db_metode),
                'amount'     => $order ? $order->total : 0,
                'status'     => 'pending',
                'expired_at' => date('Y-m-d H:i:s', strtotime('+15 minutes')),
            ]);
        }

        redirect('payment/' . $order_id);
    }

    // AJAX cek status pembayaran
    public function verify($order_id = null) {
        if (!$order_id) {
            $this->json(['status' => 'error'], 400);
            return;
        }

        $payment = $this->Payment_model->getByOrder($order_id);

        $this->json([
            'status' => $payment->status ?? 'pending'
        ]);
    }

    // Halaman status pembayaran
    public function status($order_id = null) {
        if (!$order_id) redirect('/');

        $order   = $this->Order_model->getWithItems($order_id);
        $payment = $this->Payment_model->getByOrder($order_id);

        if (empty($order)) {
            $this->session->set_flashdata('error', 'Order tidak ditemukan.');
            redirect('/');
        }

        $data['order']        = $order;
        $data['payment']      = $payment;
        $data['page_title']   = 'Status Pembayaran - Kamadhatu';
        $data['content_view'] = 'customer/payment_status';
        $data['lang']         = $this->session->userdata('lang') ?? 'id';
        $data['table_no']     = $this->session->userdata('table_no') ?? '';

        $this->render('customer/payment_status', $data);
    }

    // DEMO PRESENTASI - Simulasi pembayaran berhasil
    public function demo_success($order_id = null) {
        if (!$order_id) redirect('/');

        $payment = $this->Payment_model->getByOrder($order_id);

        if (!$payment) {
            $this->session->set_flashdata('error', 'Data pembayaran tidak ditemukan.');
            redirect('/');
        }

        $this->db->where('order_id', $order_id);
        $this->db->update('payments', ['status' => 'success']);

        redirect('payment/status/' . $order_id);
    }

    // Generate Midtrans Snap Token
    public function snap($order_id = null) {
        if (!$order_id) { $this->json(['error' => 'Invalid order'], 400); return; }

        require_once APPPATH . 'third_party/midtrans-php-master/Midtrans.php';

        \Midtrans\Config::$serverKey    = $this->config->item('midtrans_server_key');
        \Midtrans\Config::$isProduction = $this->config->item('midtrans_is_production');
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $order   = $this->Order_model->getWithItems($order_id);
        $payment = $this->Payment_model->getByOrder($order_id);

        if (!$order || !$payment) { $this->json(['error' => 'Data tidak ditemukan'], 404); return; }

        $params = [
            'transaction_details' => [
                'order_id'     => 'KAMA-' . $order_id . '-' . time(),
                'gross_amount' => (int) $payment->amount,
            ],
            'customer_details' => [
                'first_name' => $order->customer_name ?? 'Customer',
            ],
            'item_details' => array_map(fn($item) => [
                'id'       => $item->menu_id,
                'price'    => (int) $item->price,
                'quantity' => (int) $item->qty,
                'name'     => substr($item->name ?? 'Menu', 0, 50),
            ], $order->items ?? []),
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $this->json(['token' => $snapToken]);
        } catch (Exception $e) {
            $this->json(['error' => $e->getMessage()], 500);
        }
    }

    // Midtrans notification callback
    public function notification() {
        require_once APPPATH . 'third_party/midtrans-php-master/Midtrans.php';

        \Midtrans\Config::$serverKey    = $this->config->item('midtrans_server_key');
        \Midtrans\Config::$isProduction = $this->config->item('midtrans_is_production');

        $notif = new \Midtrans\Notification();

        $transaction = $notif->transaction_status;
        $fraud       = $notif->fraud_status;
        $order_id    = preg_replace('/KAMA-(\d+)-\d+/', '$1', $notif->order_id);

        if ($transaction == 'capture' && $fraud == 'accept') {
            $status = 'success';
        } elseif ($transaction == 'settlement') {
            $status = 'success';
        } elseif (in_array($transaction, ['cancel', 'deny', 'expire'])) {
            $status = 'failed';
        } else {
            $status = 'pending';
        }

        $this->Payment_model->update_status($order_id, $status);
        if ($status === 'success') {
            $this->Order_model->updateStatus($order_id, 'diterima');
        }

        $this->json(['status' => 'ok']);
    }
}