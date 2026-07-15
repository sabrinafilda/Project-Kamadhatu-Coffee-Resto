<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ============================================================
// MODEL: Order_model
// ============================================================
class Order_model extends CI_Model {

    public function create($data) {
        $this->db->insert('orders', $data);
        return $this->db->insert_id();
    }

    public function insertItems($items) {
        return $this->db->insert_batch('order_items', $items);
    }

    public function getById($id) {
        return $this->db->where('order_id', $id)->get('orders')->row();
    }

    public function getWithItems($id) {
        $order = $this->getById($id);
        if ($order) {
            $order->items = $this->db
                ->select('oi.*, m.photo')
                ->from('order_items oi')
                ->join('menus m', 'm.menu_id = oi.menu_id', 'left')
                ->where('oi.order_id', $id)
                ->get()->result();
        }
        return $order;
    }

    public function getAll($status = null, $limit = 50) {
        $this->db->select('o.*, t.table_no, p.status as pay_status, p.method as pay_method');
        $this->db->from('orders o');
        $this->db->join('tables t', 't.table_id = o.table_id', 'left');
        $this->db->join('payments p', 'p.order_id = o.order_id', 'left');
        if ($status) $this->db->where('o.status', $status);
        $this->db->order_by('o.created_at', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    public function updateStatus($id, $status) {
        return $this->db->where('order_id', $id)->update('orders', [
            'status'     => $status,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    // ── Dashboard stats ────────────────────────────────────

    public function countByStatus($status) {
        if ($status === null) return $this->db->count_all_results('orders');
        return $this->db->where('status', $status)->count_all_results('orders');
    }

    public function totalRevenueToday() {
        $this->db->select_sum('o.total');
        $this->db->from('orders o');
        $this->db->join('payments p', 'p.order_id = o.order_id');
        $this->db->where('LOWER(p.status)', 'success');
        $this->db->where('DATE(o.created_at)', date('Y-m-d'));
        return $this->db->get()->row()->total ?? 0;
    }

    /**
     * Total omzet bulan berjalan (payment success).
     */
    public function totalRevenueThisMonth() {
        $this->db->select_sum('o.total');
        $this->db->from('orders o');
        $this->db->join('payments p', 'p.order_id = o.order_id');
        $this->db->where('LOWER(p.status)', 'success');
        $this->db->where("DATE_FORMAT(o.created_at, '%Y-%m') =", date('Y-m'));
        return $this->db->get()->row()->total ?? 0;
    }

    /**
     * Jumlah item terjual hari ini (payment success).
     */
    public function itemsSoldToday() {
        $this->db->select_sum('oi.qty');
        $this->db->from('order_items oi');
        $this->db->join('orders o', 'o.order_id = oi.order_id');
        $this->db->join('payments p', 'p.order_id = o.order_id');
        $this->db->where('LOWER(p.status)', 'success');
        $this->db->where('DATE(o.created_at)', date('Y-m-d'));
        return (int) ($this->db->get()->row()->qty ?? 0);
    }

    /**
     * Jumlah item terjual bulan berjalan (payment success).
     */
    public function itemsSoldMonth() {
        $this->db->select_sum('oi.qty');
        $this->db->from('order_items oi');
        $this->db->join('orders o', 'o.order_id = oi.order_id');
        $this->db->join('payments p', 'p.order_id = o.order_id');
        $this->db->where('LOWER(p.status)', 'success');
        $this->db->where("DATE_FORMAT(o.created_at, '%Y-%m') =", date('Y-m'));
        return (int) ($this->db->get()->row()->qty ?? 0);
    }

    /**
     * Penjualan 7 hari terakhir (per hari).
     * Fix: pakai LOWER(p.status) biar cocok meski di DB nilainya 'Success' atau 'success'.
     */
    public function last7DaySales() {
        $this->db->select("DATE(o.created_at) as tgl, SUM(o.total) as total, COUNT(*) as jumlah");
        $this->db->from('orders o');
        $this->db->join('payments p', 'p.order_id = o.order_id');
        $this->db->where('LOWER(p.status)', 'success');
        $this->db->where("DATE(o.created_at) >=", date('Y-m-d', strtotime('-6 days')));
        $this->db->group_by('DATE(o.created_at)');
        $this->db->order_by('tgl', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Penjualan 12 bulan terakhir (per bulan).
     * Dipakai untuk grafik bulanan di dashboard.
     */
    public function monthlySales() {
        $this->db->select("DATE_FORMAT(o.created_at, '%Y-%m') as bulan, DATE_FORMAT(o.created_at, '%b %Y') as label, SUM(o.total) as total, COUNT(*) as jumlah");
        $this->db->from('orders o');
        $this->db->join('payments p', 'p.order_id = o.order_id');
        $this->db->where('LOWER(p.status)', 'success');
        $this->db->where("o.created_at >=", date('Y-m-01', strtotime('-11 months')));
        $this->db->group_by("DATE_FORMAT(o.created_at, '%Y-%m')");
        $this->db->order_by('bulan', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Menu terlaris, opsional difilter per periode:
     * 'today' | 'week' | 'month' | 'year' | 'all'
     */
    public function topMenus($limit = 5, $period = 'all') {
        $this->db->select('oi.name, SUM(oi.qty) as total_qty');
        $this->db->from('order_items oi');
        $this->db->join('orders o', 'o.order_id = oi.order_id');
        $this->db->where('o.status', 'selesai');

        switch ($period) {
            case 'today':
                $this->db->where('DATE(o.created_at)', date('Y-m-d'));
                break;
            case 'week':
                $this->db->where('o.created_at >=', date('Y-m-d 00:00:00', strtotime('monday this week')));
                break;
            case 'month':
                $this->db->where('o.created_at >=', date('Y-m-01 00:00:00'));
                break;
            case 'year':
                $this->db->where('o.created_at >=', date('Y-01-01 00:00:00'));
                break;
            case 'all':
            default:
                // tanpa filter tanggal
                break;
        }

        $this->db->group_by('oi.menu_id');
        $this->db->order_by('total_qty', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }
}