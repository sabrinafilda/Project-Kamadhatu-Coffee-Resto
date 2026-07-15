<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ============================================================
// CONTROLLER: customer/Dev
// HANYA UNTUK DEVELOPMENT/TESTING — JANGAN DIPAKAI DI PRODUKSI
// Hapus controller ini sebelum aplikasi live.
// ============================================================
class Dev extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Table_model');
    }

    // Halaman list semua meja + QR code + tombol simulasi scan
    public function qr() {
        $tables = $this->Table_model->getAll();

        $this->load->view('customer/dev_qr', [
            'tables' => $tables,
        ]);
    }
}