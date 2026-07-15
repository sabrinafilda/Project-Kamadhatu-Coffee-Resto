<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

    public function __construct() { parent::__construct(); $this->load->model('User_model'); }

    public function login() {
        if ($this->session->userdata('admin_logged_in')) redirect('admin/dashboard');
        $this->load->view('auth/login', $this->data);
    }

    public function doLogin() {
        $email    = $this->input->post('email');
        $password = $this->input->post('password');
        $user     = $this->User_model->verify($email, $password);
        if (!$user) {
            $this->session->set_flashdata('error', 'Email atau password salah.');
            redirect('admin/login');
        }
        $this->session->set_userdata([
            'admin_logged_in' => true,
            'admin_user'      => [
                'user_id' => $user->user_id,
                'name'    => $user->name,
                'email'   => $user->email,
                'role'    => $user->role,
            ],
        ]);
        redirect('admin/dashboard');
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('admin/login');
    }

    /**
     * Ganti bahasa aktif (id/en), simpan ke session, lalu kembali ke halaman asal.
     * URL: admin/lang/id atau admin/lang/en
     * Catatan: kode harus persis 'id' atau 'en' karena itu nama folder di application/language/
     */
    public function lang($code = 'id') {
        $allowed = ['id', 'en'];
        if (!in_array($code, $allowed)) {
            $code = 'id';
        }
        $this->session->set_userdata('lang', $code);

        // Kembali ke halaman sebelumnya kalau ada, kalau tidak ke dashboard
        $referer = $this->input->server('HTTP_REFERER');
        redirect($referer ?: 'admin/dashboard');
    }
}