<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Main extends CI_Controller {
    public function index() {
        redirect('customer/Home/index');
        // atau bisa juga langsung load: $this->load->library('...'); dst
    }
}