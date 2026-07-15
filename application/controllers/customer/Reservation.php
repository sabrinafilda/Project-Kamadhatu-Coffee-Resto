<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reservation extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Reservation_model', 'Table_model']);
    }

    public function index() {
        $tables = $this->Table_model->getAll();
        $this->render('customer/reservation', ['tables' => $tables]);
    }

    public function store() {
        $this->load->library('form_validation');
        $this->form_validation->set_rules('customer_name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('res_date', 'Tanggal', 'required');
        $this->form_validation->set_rules('res_time', 'Jam', 'required');
        $this->form_validation->set_rules('guests', 'Jumlah Tamu', 'required|integer|greater_than[0]');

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
        redirect(base_url('reservation'));
    }
}