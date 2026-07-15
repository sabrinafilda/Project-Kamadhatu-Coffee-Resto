<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ============================================================
// CONTROLLER: customer/Home
// ============================================================
class Home extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Table_model', 'Category_model']);
    }

    // Landing page (isi nama)
    public function index() {
        $table_id  = $this->session->userdata('table_id');
        $table_no  = $this->session->userdata('table_no');

        $last_order_id = $this->session->userdata('last_order_id');
        $active_order = null;
        $active_payment = null;
        if ($last_order_id) {
            $this->load->model(['Order_model', 'Payment_model']);
            $active_order = $this->Order_model->getById($last_order_id);
            if ($active_order && !in_array($active_order->status, ['selesai', 'dibatalkan'])) {
                $active_payment = $this->Payment_model->getByOrder($last_order_id);
            }
        }

        $this->render('customer/landing', [
            'table_no'       => $table_id ? $table_no : null,
            'active_order'   => $active_order,
            'active_payment' => $active_payment,
        ]);
    }

    // Scan QR → simpan meja ke session → arahkan ke landing/form isi nama
public function scan($token)
{
    $table = $this->Table_model->getByToken($token);

    if (!$table) {
        show_404();
        return;
    }

    $this->session->set_userdata([
        'table_id' => $table->table_id,
        'table_no' => $table->table_no,
    ]);

    redirect('customer/Home');
}

// Simpan nama customer & mulai sesi
public function start()
{
    $name = trim($this->input->post('customer_name'));

    if ($name === '') {
        $this->session->set_flashdata('error', 'Nama tidak boleh kosong');
        redirect('customer/Home');
        return;
    }

    $this->session->set_userdata('customer_name', $name);

    redirect('customer/Menu'); // ← ini masih placeholder, harus diganti!
}

    // Ganti bahasa
    public function setLang($lang) {
        $allowed = ['id','en'];
        if (!in_array($lang, $allowed)) $lang = 'id';
        $this->session->set_userdata('lang', $lang);
        redirect($this->input->server('HTTP_REFERER') ?: '/');
    }

    public function reset()
{
    $this->session->sess_destroy();
    redirect('customer/Home');
}
}
