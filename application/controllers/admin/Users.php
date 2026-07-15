<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends Admin_Controller {

    public function __construct() { parent::__construct(); $this->load->model('User_model'); }

    public function index() {
        $this->requireRole('admin');
        $this->render('admin/users', ['users' => $this->User_model->getAll()]);
    }

    public function create() {
        $this->requireRole('admin');
        $this->render('admin/user_form', ['user' => null]);
    }

    public function store() {
        $this->requireRole('admin');
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name','Nama','required');
        $this->form_validation->set_rules('email','Email','required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password','Password','required|min_length[6]');
        if (!$this->form_validation->run()) { $this->create(); return; }
        $this->User_model->create([
            'name'     => $this->input->post('name'),
            'email'    => $this->input->post('email'),
            'password' => $this->input->post('password'),
            'role'     => $this->input->post('role'),
        ]);
        redirect('admin/users');
    }

    public function edit($id) {
        $this->requireRole('admin');
        $user = $this->User_model->getById($id);
        if (!$user) show_404();
        $this->render('admin/user_form', ['user' => $user]);
    }

    public function update($id) {
        $this->requireRole('admin');
        $this->User_model->update($id, [
            'name'     => $this->input->post('name'),
            'email'    => $this->input->post('email'),
            'password' => $this->input->post('password'),
            'role'     => $this->input->post('role'),
        ]);
        redirect('admin/users');
    }

    public function delete($id) {
        $this->requireRole('admin');
        if ($id == $this->current_user->user_id) { redirect('admin/users'); }
        $this->User_model->delete($id);
        redirect('admin/users');
    }
}