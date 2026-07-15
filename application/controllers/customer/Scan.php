<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Scan extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Table_model');
    }
    public function index($token = null) {
        if (!$token) show_404();
        $table = $this->Table_model->getByToken($token);
        if (!$table) {
            show_error('QR Code tidak valid atau meja tidak aktif.', 404);
            return;
        }
        $this->session->set_userdata([
            'table_id' => $table->table_id,
            'table_no' => $table->table_no,
        ]);
        redirect('customer/menu');
    }
}