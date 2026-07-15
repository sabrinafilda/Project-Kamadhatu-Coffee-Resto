<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MY_Controller — base controller semua halaman
 * Menyediakan: load view dengan layout, data shared, helper lang
 */
class MY_Controller extends CI_Controller {

    protected $data = [];

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library(['session']);
        $this->load->helper(['url','html','form','language']);

        // Bahasa aktif
        $lang = $this->session->userdata('lang') ?? 'id';
        $this->lang->load('app', $lang);
        $this->data['lang']       = $lang;
        $this->data['base_url']   = base_url();
        $this->data['site_name']  = 'Kamadhatu';
    }

    /**
     * Render view dengan layout
     */
    protected function render($view, $data = [], $layout = 'customer') {
        $data = array_merge($this->data, $data);
        $data['content_view'] = $view;
        $this->load->view("layouts/{$layout}", $data);
    }

    /**
     * JSON response untuk AJAX
     */
    protected function json($data, $code = 200) {
        $this->output
            ->set_status_header($code)
            ->set_content_type('application/json')
            ->set_output(json_encode($data));
    }
}

/**
 * Admin_Controller — base untuk semua controller admin
 */
class Admin_Controller extends MY_Controller {

    protected $current_user;

    public function __construct() {
        parent::__construct();

        // Cek session login
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }

        $this->current_user = (object) $this->session->userdata('admin_user');
        $this->data['current_user'] = $this->current_user;
    }

    /**
     * Cek hak akses berdasarkan role
     */
    protected function requireRole(...$roles) {
        if (!in_array($this->current_user->role, $roles)) {
            show_error('Akses ditolak.', 403);
        }
    }

    protected function render($view, $data = [], $layout = 'admin') {
        $data = array_merge($this->data, $data);
        $data['content_view'] = $view;
        $this->load->view("layouts/{$layout}", $data);
    }
}