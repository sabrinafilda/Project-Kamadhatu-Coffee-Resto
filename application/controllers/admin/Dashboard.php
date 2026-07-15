<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends Admin_Controller {

    public function __construct() { parent::__construct(); $this->load->model('Order_model'); }

    public function index() {
        if (in_array($this->current_user->role, ['dapur', 'kasir'], true)) {
            redirect('admin/orders');
        }

        $this->render('admin/dashboard', [
            'total_orders'        => $this->Order_model->countByStatus(null),
            'pending_orders'      => $this->Order_model->countByStatus('diterima'),
            'process_orders'      => $this->Order_model->countByStatus('diproses'),
            'done_orders'         => $this->Order_model->countByStatus('selesai'),
            'revenue_today'       => $this->Order_model->totalRevenueToday(),
            'revenue_this_month'  => $this->Order_model->totalRevenueThisMonth(),
            'items_sold_today'    => $this->Order_model->itemsSoldToday(),
            'items_sold_month'    => $this->Order_model->itemsSoldMonth(),
            'sales_chart'         => $this->Order_model->last7DaySales(),
            'monthly_sales'       => $this->Order_model->monthlySales(),
            'top_menus'           => $this->Order_model->topMenus(5, 'all'),
        ]);
    }

    public function stats() {
        $this->json([
            'pending' => $this->Order_model->countByStatus('diterima'),
            'process' => $this->Order_model->countByStatus('diproses'),
        ]);
    }

    /**
     * Endpoint AJAX untuk filter Menu Terlaris.
     * Dipanggil oleh JS di views/admin/dashboard.php
     * GET admin/dashboard/topMenus?period=today|week|month|year|all
     */
    public function topMenus() {
        $allowed = ['today', 'week', 'month', 'year', 'all'];
        $period  = $this->input->get('period', true);
        if (!in_array($period, $allowed, true)) $period = 'all';

        $menus = $this->Order_model->topMenus(5, $period);

        $this->json([
            'menus' => array_map(function ($m) {
                return [
                    'name'      => $m->name,
                    'total_qty' => (int) $m->total_qty,
                ];
            }, $menus),
        ]);
    }

    public function setLang($lang) {
        $allowed = ['id','en'];
        if (!in_array($lang, $allowed)) $lang = 'id';
        $this->session->set_userdata('lang', $lang);
        redirect($this->input->server('HTTP_REFERER') ?: 'admin/dashboard');
    }
}