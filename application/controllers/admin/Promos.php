<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Promos extends Admin_Controller {

    public function __construct() { parent::__construct(); $this->load->model('Promo_model'); }

    public function index() {
        $this->render('admin/promos', ['promos' => $this->Promo_model->getAll()]);
    }

    public function create() {
        $this->requireRole('admin', 'kasir');
        $this->render('admin/promo_form', ['promo' => null]);
    }

    public function store() {
        $this->requireRole('admin', 'kasir');
        $this->Promo_model->create([
            'title'        => $this->input->post('title'),
            'description'  => $this->input->post('description'),
            'discount_pct' => $this->input->post('discount_pct'),
            'start_date'   => $this->input->post('start_date'),
            'end_date'     => $this->input->post('end_date'),
            'is_active'    => $this->input->post('is_active') ? 1 : 0,
        ]);
        $this->session->set_flashdata('success', 'Promo berhasil ditambahkan.');
        redirect('admin/promos');
    }

    public function edit($id) {
        $this->requireRole('admin', 'kasir');
        $promo = $this->Promo_model->getById($id);
        if (!$promo) show_404();
        $this->render('admin/promo_form', ['promo' => $promo]);
    }

    public function update($id) {
        $this->requireRole('admin', 'kasir');
        $this->Promo_model->update($id, [
            'title'        => $this->input->post('title'),
            'description'  => $this->input->post('description'),
            'discount_pct' => $this->input->post('discount_pct'),
            'start_date'   => $this->input->post('start_date'),
            'end_date'     => $this->input->post('end_date'),
            'is_active'    => $this->input->post('is_active') ? 1 : 0,
        ]);
        redirect('admin/promos');
    }

    public function toggle($id) {
        $this->Promo_model->toggle($id);
        $this->json(['success' => true]);
    }
}