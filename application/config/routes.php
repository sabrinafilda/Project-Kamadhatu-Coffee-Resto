<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// ─── DEFAULT ─────────────────────────────────────────────────
$route['default_controller'] = 'main';
$route['404_override']       = '';
$route['translate_uri_dashes'] = FALSE;

// ─── CUSTOMER ROUTES ──────────────────────────────────────────
$route['']                          = 'customer/Home/index';
$route['scan/(:any)'] = 'customer/Scan/index/$1';         // scan QR
$route['menu']                      = 'customer/Menu/index';
$route['menu/detail/(:num)']        = 'customer/Menu/detail/$1';
$route['cart']                      = 'customer/Cart/index';
$route['cart/add']                  = 'customer/Cart/add';
$route['cart/update']               = 'customer/Cart/update';
$route['cart/remove/(:num)']        = 'customer/Cart/remove/$1';
$route['cart/clear']                = 'customer/Cart/clear';
$route['checkout']                  = 'customer/Checkout/index';
$route['checkout/process']          = 'customer/Checkout/process';
$route['payment/(:num)']            = 'customer/Payment/index/$1';
$route['payment/verify/(:num)']     = 'customer/Payment/verify/$1';
$route['payment/status/(:num)']     = 'customer/Payment/status/$1';
$route['payment/demo_success/(:num)'] = 'customer/Payment/demo_success/$1';
$route['payment/snap/(:num)']      = 'customer/Payment/snap/$1';
$route['payment/notification']     = 'customer/Payment/notification';
$route['reservation']               = 'customer/Reservation/index';
$route['reservation/store']         = 'customer/Reservation/store';
$route['lang/(:any)']               = 'customer/Home/setLang/$1';
$route['customer/orders/(:num)']    = 'customer/Orders/index/$1';

// ─── ADMIN AUTH ───────────────────────────────────────────────
$route['admin']                     = 'admin/Auth/login';
$route['admin/login']               = 'admin/Auth/login';
$route['admin/login/post']          = 'admin/Auth/doLogin';
$route['admin/logout']              = 'admin/Auth/logout';

// ─── ADMIN DASHBOARD ─────────────────────────────────────────
$route['admin/dashboard']           = 'admin/Dashboard/index';
$route['admin/dashboard/stats']     = 'admin/Dashboard/stats';         // AJAX

// ─── ADMIN ORDERS ────────────────────────────────────────────
$route['admin/orders']              = 'admin/Orders/index';
$route['admin/orders/detail/(:num)']= 'admin/Orders/detail/$1';
$route['admin/orders/status/(:num)']= 'admin/Orders/updateStatus/$1';

// ─── ADMIN MENU ──────────────────────────────────────────────
$route['admin/menus']               = 'admin/Menus/index';
$route['admin/menus/create']        = 'admin/Menus/create';
$route['admin/menus/store']         = 'admin/Menus/store';
$route['admin/menus/edit/(:num)']   = 'admin/Menus/edit/$1';
$route['admin/menus/update/(:num)'] = 'admin/Menus/update/$1';
$route['admin/menus/toggle/(:num)'] = 'admin/Menus/toggle/$1';
$route['admin/menus/delete/(:num)'] = 'admin/Menus/delete/$1';

// ─── ADMIN PROMO ─────────────────────────────────────────────
$route['admin/promos']              = 'admin/Promos/index';
$route['admin/promos/create']       = 'admin/Promos/create';
$route['admin/promos/store']        = 'admin/Promos/store';
$route['admin/promos/edit/(:num)']  = 'admin/Promos/edit/$1';
$route['admin/promos/update/(:num)']= 'admin/Promos/update/$1';
$route['admin/promos/toggle/(:num)']= 'admin/Promos/toggle/$1';

// ─── ADMIN PAYMENT ───────────────────────────────────────────
$route['admin/payments']            = 'admin/Payments/index';
$route['admin/payments/confirm/(:num)'] = 'admin/Payments/confirm/$1';
$route['admin/payments/reject/(:num)']  = 'admin/Payments/reject/$1';

// ─── ADMIN RESERVATIONS ──────────────────────────────────────
$route['admin/reservations']              = 'admin/Reservations/index';
$route['admin/reservations/confirm/(:num)']= 'admin/Reservations/confirm/$1';
$route['admin/reservations/cancel/(:num)'] = 'admin/Reservations/cancel/$1';

// ─── ADMIN QR ────────────────────────────────────────────────
$route['admin/qr']                  = 'admin/QrCode/index';
$route['admin/qr/generate/(:num)']  = 'admin/QrCode/generate/$1';
$route['admin/qr/regenerate/(:num)']= 'admin/QrCode/regenerate/$1';

// ─── ADMIN REPORTS ───────────────────────────────────────────
$route['admin/reports']             = 'admin/Reports/index';
$route['admin/reports/export']      = 'admin/Reports/export';

// ─── ADMIN USERS ─────────────────────────────────────────────
$route['admin/users']               = 'admin/Users/index';
$route['admin/users/create']        = 'admin/Users/create';
$route['admin/users/store']         = 'admin/Users/store';
$route['admin/users/edit/(:num)']   = 'admin/Users/edit/$1';
$route['admin/users/update/(:num)'] = 'admin/Users/update/$1';
$route['admin/users/delete/(:num)'] = 'admin/Users/delete/$1';

// ─── ADMIN LANG ──────────────────────────────────────────────
$route['admin/lang/(:any)']         = 'admin/Dashboard/setLang/$1';
