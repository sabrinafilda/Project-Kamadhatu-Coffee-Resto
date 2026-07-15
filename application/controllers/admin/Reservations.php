<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reservations extends Admin_Controller {

    public function __construct() { parent::__construct(); $this->load->model('Reservation_model'); }

    public function index() {
        $this->render('admin/reservations', ['reservations' => $this->Reservation_model->get_all()]);
    }

    public function confirm($id) {
        $this->Reservation_model->update($id, ['status' => 'confirmed']);
        $this->json(['success' => true]);
    }

    public function cancel($id) {
        $this->Reservation_model->update($id, ['status' => 'cancelled']);
        $this->json(['success' => true]);
    }
}