<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menus extends Admin_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Menu_model','Category_model','Promo_model']);
    }

    public function index() {
        $this->render('admin/menus', ['menus' => $this->Menu_model->getAllAdmin()]);
    }

    public function create() {
        $this->requireRole('admin', 'kasir');
        $this->render('admin/menu_form', [
            'categories' => $this->Category_model->getAll(),
            'promos'     => $this->Promo_model->getAll(true),
            'menu'       => null,
        ]);
    }

    public function store() {
        $this->requireRole('admin', 'kasir');
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name','Nama Menu','required');
        $this->form_validation->set_rules('price','Harga','required|numeric');
        if (!$this->form_validation->run()) { $this->create(); return; }

        $photo = $this->_uploadPhoto();
        if ($photo === false) {
            // Upload gagal (file dipilih tapi error) — tampilkan pesan error, jangan lanjut simpan tanpa foto diam-diam
            $this->session->set_flashdata('error', 'Gagal upload foto: ' . $this->upload->display_errors('', ''));
            redirect('admin/menus/create');
            return;
        }

        $this->Menu_model->insert([
            'category_id' => $this->input->post('category_id') ?: null,
            'promo_id'    => $this->input->post('promo_id') ?: null,
            'name'        => $this->input->post('name'),
            'description' => $this->input->post('description'),
            'price'       => $this->input->post('price'),
            'photo'       => $photo, // null kalau memang tidak pilih file, string kalau berhasil upload
            'is_active'   => 1,
        ]);
        $this->session->set_flashdata('success', 'Menu berhasil ditambahkan.');
        redirect('admin/menus');
    }

    public function edit($id) {
        $this->requireRole('admin', 'kasir');
        $menu = $this->Menu_model->getById($id);
        if (!$menu) show_404();
        $this->render('admin/menu_form', [
            'menu'       => $menu,
            'categories' => $this->Category_model->getAll(),
            'promos'     => $this->Promo_model->getAll(true),
        ]);
    }

    public function update($id) {
        $this->requireRole('admin', 'kasir');

        $photo = $this->_uploadPhoto();
        if ($photo === false) {
            $this->session->set_flashdata('error', 'Gagal upload foto: ' . $this->upload->display_errors('', ''));
            redirect('admin/menus/edit/' . $id);
            return;
        }

        $data  = [
            'category_id' => $this->input->post('category_id') ?: null,
            'promo_id'    => $this->input->post('promo_id') ?: null,
            'name'        => $this->input->post('name'),
            'description' => $this->input->post('description'),
            'price'       => $this->input->post('price'),
        ];
        if ($photo) $data['photo'] = $photo; // hanya update kolom photo kalau ada foto baru
        $this->Menu_model->update($id, $data);
        $this->session->set_flashdata('success', 'Menu berhasil diperbarui.');
        redirect('admin/menus');
    }

    public function toggle($id) {
        $this->requireRole('admin', 'kasir');
        $this->Menu_model->toggle($id);
        $this->json(['success' => true]);
    }

    public function delete($id) {
        $this->requireRole('admin', 'kasir');
        $this->Menu_model->delete($id);
        redirect('admin/menus');
    }

    /**
     * Upload foto menu.
     * Return value:
     * - null   => tidak ada file yang dipilih (form dikirim tanpa foto, ini normal)
     * - false  => ada file dipilih TAPI upload gagal (folder tidak ada, format salah, dll)
     * - string => upload berhasil, ini nama file yang tersimpan
     */
    private function _uploadPhoto() {
        if (!isset($_FILES['photo']) || !$_FILES['photo']['name']) return null;

        $upload_path = FCPATH . 'assets/img/menus/';

        // Auto-buat folder kalau belum ada, supaya tidak gagal diam-diam
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $this->load->library('upload', [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size'      => 2048,
            'encrypt_name'  => true,
        ]);

        if ($this->upload->do_upload('photo')) {
            return $this->upload->data('file_name');
        }

        return false; // upload gagal
    }
}