<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class QrCode extends Admin_Controller {

    public function __construct() { parent::__construct(); $this->load->model('Table_model'); }

    public function index() {
        $this->render('admin/qr', ['tables' => $this->Table_model->getAll()]);
    }

    public function generate($table_id) {
        $table = $this->Table_model->getById($table_id);
        if (!$table) show_404();
        $url = base_url("scan/{$table->qr_token}");
        $this->json(['url' => $url, 'table_no' => $table->table_no, 'token' => $table->qr_token]);
    }

    public function regenerate($table_id) {
        $this->requireRole('admin');
        $token = $this->Table_model->regenerateToken($table_id);
        $this->json(['success' => true, 'token' => $token, 'url' => base_url("scan/{$token}")]);
    }
}