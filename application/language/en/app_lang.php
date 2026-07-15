<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$lang['welcome_title']       = 'Welcome!';
$lang['welcome_subtitle']    = 'Please enter your name to start ordering.';
$lang['table_detected']      = 'Table %s has been detected!';
$lang['scan_qr_first']       = 'Please scan the QR Code at your table first.';
$lang['your_name']           = 'Your Name';
$lang['name_placeholder']    = 'Example: John';
$lang['start_order']         = 'Start Ordering';
$lang['make_reservation']    = 'Make a Reservation';
$lang['cart_title']          = 'Cart';
$lang['cart_empty']          = 'Your cart is empty.';
$lang['see_menu']            = 'View Menu';
$lang['subtotal']            = 'Subtotal';
$lang['tax']                 = 'Tax (11%)';
$lang['total']               = 'Total';
$lang['proceed_payment']     = 'Proceed to Payment';
$lang['clear_cart']          = 'Clear Cart';
$lang['checkout_title']      = 'Order Confirmation';
$lang['order_summary']       = 'Order Summary';
$lang['total_pay']           = 'Total Payment';
$lang['payment_method']      = 'Select Payment Method';
$lang['pay_now']             = 'Pay Now';
$lang['back_to_cart']        = '← Back to Cart';
$lang['menu_title']          = 'Our Menu';
$lang['hello']               = 'Hello, %s!';
$lang['search_placeholder']  = 'Search menu...';
$lang['search_btn']          = 'Search';
$lang['all_category']        = 'All';
$lang['menu_not_found']      = 'No menu found.';
$lang['add_to_cart']         = 'Add';
$lang['added_to_cart']       = '%s added!';
$lang['payment_title']       = 'Complete Payment';
$lang['payment_subtitle']    = 'Complete your payment before time runs out';
$lang['time_remaining']      = 'Time remaining';
$lang['method']              = 'Method';
$lang['va_number']           = 'VA Number / Destination';
$lang['copy_number']         = 'Copy Number';
$lang['how_to_transfer']     = 'How to Transfer';
$lang['transfer_step1']      = 'Open your mobile banking or digital wallet app';
$lang['transfer_step2']      = 'Select Transfer / Pay menu';
$lang['transfer_step3']      = 'Enter VA number: <strong>%s</strong>';
$lang['transfer_step4']      = 'Enter amount: <strong>Rp %s</strong>';
$lang['transfer_step5']      = 'Confirm and complete the payment';
$lang['transfer_step6']      = 'This page will automatically update after payment is successful';
$lang['time_expired']        = 'TIME EXPIRED';
$lang['payment_failed']      = 'Payment failed or expired. Please reorder.';
$lang['copied']              = 'Number copied!';
$lang['payment_success']     = 'Payment Successful!';
$lang['payment_processing']  = 'Your order is being processed by the kitchen.';
$lang['waiting_confirm']     = 'Waiting for Confirmation';
$lang['payment_verifying']   = 'Your payment is being verified.';
$lang['invoice_detail']      = 'Invoice Detail';
$lang['order_no']            = 'Order No.';
$lang['name']                = 'Name';
$lang['table']               = 'Table';
$lang['time']                = 'Time';
$lang['back_to_menu']        = 'Back to Menu';
$lang['reservation_title']   = 'Table Reservation';
$lang['reservation_success'] = 'Reservation successful! Your code: <strong>%s</strong>';
$lang['show_code']           = 'Show this code when you arrive at the restaurant.';
$lang['phone']               = 'Phone Number';
$lang['date']                = 'Date';
$lang['time_label']          = 'Time';
$lang['guests']              = 'Number of Guests';
$lang['table_pref']          = 'Table Preference';
$lang['table_optional']      = '— Select table (optional) —';
$lang['table_capacity']      = 'Table %s (capacity %s people)';
$lang['notes']               = 'Notes';
$lang['notes_placeholder']   = 'Special requests...';
$lang['submit_reservation']  = 'Make Reservation';
$lang['back']                = '← Back';
$lang['bank_transfer']       = 'Bank Transfer';

// =====================================================
// ADMIN PANEL
// =====================================================

// --- Sidebar / Layout ---
$lang['sidebar_brand']          = 'Kamadhatu';
$lang['sidebar_utama']          = 'Main';
$lang['sidebar_dashboard']      = 'Dashboard';
$lang['sidebar_pesanan_masuk']  = 'Incoming Orders';
$lang['sidebar_kelola']         = 'Manage';
$lang['sidebar_kelola_menu']    = 'Manage Menu';
$lang['sidebar_kelola_promo']   = 'Manage Promo';
$lang['sidebar_pembayaran']     = 'Payments';
$lang['sidebar_reservasi']      = 'Reservations';
$lang['sidebar_sistem']         = 'System';
$lang['sidebar_qr_meja']        = 'Table QR Code';
$lang['sidebar_laporan']        = 'Reports';
$lang['sidebar_pengguna']       = 'Users';
$lang['sidebar_logout']         = 'Logout';

// --- Dashboard ---
$lang['dashboard_total_pesanan']       = 'Total Orders';
$lang['dashboard_menunggu']            = 'Pending';
$lang['dashboard_diproses']            = 'Processing';
$lang['dashboard_pendapatan_hari_ini'] = "Today's Revenue";
$lang['dashboard_penjualan_7_hari']    = 'Sales — Last 7 Days';
$lang['dashboard_menu_terlaris']       = 'Best Selling Menu';
$lang['dashboard_belum_ada_data']      = 'No data yet.';

// --- Menu (List) ---
$lang['menus_title']           = 'Manage Menu';
$lang['menus_terdaftar']       = 'menu items registered';
$lang['menus_tambah']          = 'Add Menu';
$lang['menus_th_foto']         = 'Photo';
$lang['menus_th_nama']         = 'Name';
$lang['menus_th_kategori']     = 'Category';
$lang['menus_th_harga']        = 'Price';
$lang['menus_th_promo']        = 'Promo';
$lang['menus_th_status']       = 'Status';
$lang['menus_th_aksi']         = 'Actions';
$lang['menus_belum_ada']       = 'No menu items yet.';
$lang['menus_konfirmasi_hapus']= 'Delete this menu item?';

// --- Menu (Form) ---
$lang['menu_form_edit_title']  = 'Edit Menu';
$lang['menu_form_add_title']   = 'Add Menu';
$lang['menu_form_nama']        = 'Menu Name';
$lang['menu_form_deskripsi']   = 'Description';
$lang['menu_form_harga']       = 'Price (Rp)';
$lang['menu_form_kategori']    = 'Category';
$lang['menu_form_pilih']       = '— Select —';
$lang['menu_form_promo']       = 'Promo (optional)';
$lang['menu_form_tanpa_promo'] = '— No Promo —';
$lang['menu_form_foto']        = 'Menu Photo';
$lang['menu_form_foto_hint']   = 'Format: JPG, PNG, WEBP. Max 2MB.';
$lang['menu_form_simpan']      = 'Save Changes';
$lang['menu_form_tambah']      = 'Add Menu';
$lang['menu_form_batal']       = 'Cancel';

// --- Promo (List) ---
$lang['promos_title']          = 'Manage Promo';
$lang['promos_terdaftar']      = 'promos registered';
$lang['promos_tambah']         = 'Add Promo';
$lang['promos_th_judul']       = 'Title';
$lang['promos_th_diskon']      = 'Discount';
$lang['promos_th_periode']     = 'Period';
$lang['promos_th_status']      = 'Status';
$lang['promos_th_aksi']        = 'Actions';
$lang['promos_belum_ada']      = 'No promos yet.';

// --- Promo (Form) ---
$lang['promo_form_edit_title'] = 'Edit Promo';
$lang['promo_form_add_title']  = 'Add Promo';
$lang['promo_form_judul']      = 'Promo Title';
$lang['promo_form_deskripsi']  = 'Description';
$lang['promo_form_diskon']     = 'Discount (%)';
$lang['promo_form_mulai']      = 'Start Date';
$lang['promo_form_selesai']    = 'End Date';
$lang['promo_form_aktifkan']   = 'Activate Promo';
$lang['promo_form_simpan']     = 'Save Changes';
$lang['promo_form_tambah']     = 'Add Promo';
$lang['promo_form_batal']      = 'Cancel';

// --- Orders (List) ---
$lang['orders_title']          = 'Incoming Orders';
$lang['orders_filter_semua']   = 'All';
$lang['orders_filter_diterima']= 'Received';
$lang['orders_filter_diproses']= 'Processing';
$lang['orders_filter_diantar'] = 'Delivering';
$lang['orders_filter_selesai'] = 'Completed';
$lang['orders_th_nama']        = 'Name';
$lang['orders_th_meja']        = 'Table';
$lang['orders_th_total']       = 'Total';
$lang['orders_th_metode']      = 'Method';
$lang['orders_th_status']      = 'Status';
$lang['orders_th_waktu']       = 'Time';
$lang['orders_th_aksi']        = 'Actions';
$lang['orders_belum_ada']      = 'No orders yet.';
$lang['orders_ubah_status']    = 'Change Status';
$lang['orders_konfirmasi_ubah']= "Change this order's status?";

// --- Order Detail ---
$lang['order_detail_title']         = 'Order Detail';
$lang['order_detail_info_pesanan']  = 'Order Info';
$lang['order_detail_no_pesanan']    = 'Order No.';
$lang['order_detail_customer']      = 'Customer';
$lang['order_detail_meja']          = 'Table';
$lang['order_detail_meja_prefix']   = 'Table';
$lang['order_detail_waktu']         = 'Time';
$lang['order_detail_status']        = 'Status';
$lang['order_detail_update_status'] = 'Update Status';
$lang['order_detail_item_pesanan']  = 'Order Items';
$lang['order_detail_th_menu']       = 'Menu';
$lang['order_detail_th_qty']        = 'Qty';
$lang['order_detail_th_harga']      = 'Price';
$lang['order_detail_th_subtotal']   = 'Subtotal';
$lang['order_detail_subtotal']      = 'Subtotal';
$lang['order_detail_pajak']         = 'Tax';
$lang['order_detail_total']         = 'Total';
$lang['order_detail_kembali']       = '← Back to Orders';
$lang['order_detail_konfirmasi_status'] = 'Change status to';

// --- Payments ---
$lang['payments_title']           = 'Payment Verification';
$lang['payments_filter_semua']    = 'All';
$lang['payments_filter_pending']  = 'Pending';
$lang['payments_filter_success']  = 'Success';
$lang['payments_filter_failed']   = 'Failed';
$lang['payments_filter_expired']  = 'Expired';
$lang['payments_th_order']        = '#Order';
$lang['payments_th_customer']     = 'Customer';
$lang['payments_th_meja']         = 'Table';
$lang['payments_th_metode']       = 'Method';
$lang['payments_th_va']           = 'VA Number';
$lang['payments_th_total']        = 'Total';
$lang['payments_th_status']       = 'Status';
$lang['payments_th_aksi']         = 'Actions';
$lang['payments_belum_ada']       = 'No payment data yet.';
$lang['payments_konfirmasi']      = 'Confirm';
$lang['payments_terverifikasi']   = 'Verified';
$lang['payments_konfirmasi_tanya']= 'Confirm this payment?';
$lang['payments_tolak_tanya']     = 'Reject this payment?';

// --- Reservations (Admin) ---
$lang['reservations_title']          = 'Manage Reservations';
$lang['reservations_filter_semua']   = 'All';
$lang['reservations_filter_pending'] = 'Pending';
$lang['reservations_filter_confirmed']='Confirmed';
$lang['reservations_filter_cancelled']='Cancelled';
$lang['reservations_th_nama']        = 'Name';
$lang['reservations_th_hp']          = 'Phone';
$lang['reservations_th_meja']        = 'Table';
$lang['reservations_th_tanggal']     = 'Date & Time';
$lang['reservations_th_tamu']        = 'Guests';
$lang['reservations_th_status']      = 'Status';
$lang['reservations_th_aksi']        = 'Actions';
$lang['reservations_belum_ada']      = 'No reservations yet.';
$lang['reservations_belum_dipilih']  = 'Not yet assigned';
$lang['reservations_orang']          = 'guests';
$lang['reservations_konfirmasi_batal']= 'Cancel this reservation?';

// --- QR Code (Admin) ---
$lang['qr_title']        = 'Table QR Code';
$lang['qr_deskripsi']    = "Scan the QR code below to go directly to that table's ordering page.";
$lang['qr_meja']         = 'Table';
$lang['qr_kapasitas']    = 'Capacity';
$lang['qr_orang']        = 'guests';
$lang['qr_print']        = 'Print';
$lang['qr_belum_siap']   = 'QR not ready yet, wait a moment and try again.';
$lang['qr_konfirmasi_regen'] = "Regenerate this table's QR code? The old QR will no longer work.";
$lang['qr_scan_untuk_pesan'] = 'Scan to order';

// --- Reports ---
$lang['reports_title']          = 'Sales Reports';
$lang['reports_dari_tanggal']   = 'From Date';
$lang['reports_sampai_tanggal'] = 'To Date';
$lang['reports_filter']         = 'Filter';
$lang['reports_total_transaksi']= 'Total Transactions';
$lang['reports_pesanan_selesai']= 'Completed Orders';
$lang['reports_total_pendapatan']= 'Total Revenue';
$lang['reports_th_customer']    = 'Customer';
$lang['reports_th_meja']        = 'Table';
$lang['reports_th_total']       = 'Total';
$lang['reports_th_metode']      = 'Method';
$lang['reports_th_status_order']= 'Order Status';
$lang['reports_th_status_bayar']= 'Payment Status';
$lang['reports_th_waktu']       = 'Time';
$lang['reports_tidak_ada_data'] = 'No data for this period.';

// --- Users (List) ---
$lang['users_title']           = 'Manage Users';
$lang['users_terdaftar']       = 'users registered';
$lang['users_tambah']          = 'Add User';
$lang['users_th_nama']         = 'Name';
$lang['users_th_email']        = 'Email';
$lang['users_th_role']         = 'Role';
$lang['users_th_dibuat']       = 'Created';
$lang['users_th_aksi']         = 'Actions';
$lang['users_anda']            = 'You';
$lang['users_konfirmasi_hapus']= 'Delete this user?';

// --- Users (Form) ---
$lang['user_form_edit_title']  = 'Edit User';
$lang['user_form_add_title']   = 'Add User';
$lang['user_form_nama']        = 'Full Name';
$lang['user_form_email']       = 'Email';
$lang['user_form_password']    = 'Password';
$lang['user_form_password_hint']= '(leave blank to keep unchanged)';
$lang['user_form_password_placeholder'] = 'Min. 6 characters';
$lang['user_form_role']        = 'Role';
$lang['user_form_role_admin'] = 'Admin';
$lang['user_form_role_kasir']  = 'Cashier';
$lang['user_form_role_dapur']  = 'Kitchen';
$lang['user_form_simpan']      = 'Save Changes';
$lang['user_form_tambah']      = 'Add User';
$lang['user_form_batal']       = 'Cancel';

// --- Status umum (dipakai di banyak tempat) ---
$lang['status_diterima']    = 'Received';
$lang['status_diproses']    = 'Processing';
$lang['status_diantar']     = 'Delivering';
$lang['status_selesai']     = 'Completed';
$lang['status_dibatalkan']  = 'Cancelled';
$lang['status_pending']     = 'Pending';
$lang['status_success']     = 'Success';
$lang['status_failed']      = 'Failed';
$lang['status_expired']     = 'Expired';
$lang['status_confirmed']   = 'Confirmed';
$lang['status_cancelled']   = 'Cancelled';

// --- Dashboard tambahan (grafik bulanan) ---
$lang['dashboard_penjualan_bulanan']      = 'Sales — Last 12 Months';
$lang['dashboard_total_pemasukan_bulanan']= 'Monthly Revenue Summary';
$lang['dashboard_bulan']                  = 'Month';
$lang['dashboard_pemasukan']              = 'Revenue';
$lang['dashboard_total']                  = 'Total';

// --- Dashboard redesign ---
$lang['dashboard_omzet_hari_ini']        = "Today's Revenue";
$lang['dashboard_omzet_bulan_ini']       = "This Month's Revenue";
$lang['dashboard_menu_terjual_hari_ini'] = 'Items Sold Today';
$lang['dashboard_menu_terjual_bulan_ini']= 'Items Sold This Month';
$lang['dashboard_grafik_pesanan']        = 'Sales Chart';
$lang['dashboard_harian']               = 'Daily';
$lang['dashboard_bulanan']              = 'Monthly';
$lang['dashboard_hari_ini']             = 'Today';
$lang['dashboard_pekan_ini']            = 'This Week';
$lang['dashboard_bulan_ini']            = 'This Month';
$lang['dashboard_tahun_ini']            = 'This Year';
$lang['dashboard_semua']                = 'All Time';