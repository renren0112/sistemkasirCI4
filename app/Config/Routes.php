<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

if (file_exists(SYSTEMPATH . 'Config/Routes.php')) {
    require SYSTEMPATH . 'Config/Routes.php';
}

/*
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false); 

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// 1. FRONTEND
$routes->get('/', 'Home::index');

// 2. AUTH
$routes->get('/login', 'Auth::index');
$routes->post('/login', 'Auth::login');
$routes->get('/logout', 'Auth::logout');
$routes->get('/forgot-password', 'Auth::forgotPassword');
$routes->post('/forgot-password/process', 'Auth::processForgotPassword');

// 3. DASHBOARD
$routes->get('/dashboard', 'Dashboard::index', ['filter' => 'auth']);

// 4. BARANG
$routes->group('barang', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Barang::index');
    $routes->get('create', 'Barang::create');
    $routes->post('store', 'Barang::store');
    $routes->get('edit/(:num)', 'Barang::edit/$1');
    $routes->post('update/(:num)', 'Barang::update/$1');
    $routes->post('delete/(:num)', 'Barang::delete/$1');
});

// 5. PEMBELIAN
$routes->group('pembelian', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Pembelian::index');
    $routes->get('create', 'Pembelian::create');
    $routes->post('store', 'Pembelian::store');
    $routes->post('delete/(:num)', 'Pembelian::delete/$1');
    $routes->get('detail/(:num)', 'Pembelian::detail/$1');
});

// 6. PENJUALAN
$routes->group('penjualan', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Penjualan::index');
    $routes->get('create', 'Penjualan::create');
    $routes->post('store', 'Penjualan::store');
    $routes->post('delete/(:num)', 'Penjualan::delete/$1');
    $routes->get('detail/(:num)', 'Penjualan::detail/$1');
    $routes->get('cetak_struk/(:num)', 'Penjualan::cetak_struk/$1');
});

// 7. KAS
$routes->group('kas', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Kas::index');
    $routes->get('create', 'Kas::create');
    $routes->post('store', 'Kas::store');
    $routes->post('delete/(:num)', 'Kas::delete/$1');
});

// 8. LAPORAN
$routes->group('laporan', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Laporan::index');
    $routes->post('cetak_penjualan', 'Laporan::cetak_penjualan');
    $routes->post('cetak_pembelian', 'Laporan::cetak_pembelian');
    $routes->post('cetak_kas', 'Laporan::cetak_kas');
    $routes->post('cetak_supplier', 'Laporan::cetak_supplier');
    $routes->post('cetak_laba_item', 'Laporan::cetak_laba_item');
    $routes->post('cetak_laba_rugi', 'Laporan::cetak_laba_rugi');
});

// 9. USER
$routes->group('user', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'User::index');
    $routes->get('create', 'User::create');
    $routes->post('store', 'User::store');
    $routes->get('edit/(:num)', 'User::edit/$1');
    $routes->post('update/(:num)', 'User::update/$1');
    $routes->post('delete/(:num)', 'User::delete/$1');
});

// 10. SUPPLIER
$routes->group('supplier', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Supplier::index');
    $routes->get('create', 'Supplier::create');
    $routes->post('store', 'Supplier::store');
    $routes->get('edit/(:num)', 'Supplier::edit/$1');
    $routes->post('update/(:num)', 'Supplier::update/$1');
    $routes->post('delete/(:num)', 'Supplier::delete/$1');
});

// 11. WEBSITE / CMS
$routes->group('website', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Website::index');
    $routes->post('update_settings', 'Website::update_settings');
    $routes->post('update_about', 'Website::update_about'); // About Upload

    // Services
    $routes->post('add_service', 'Website::add_service');
    $routes->get('delete_service/(:num)', 'Website::delete_service/$1');
    
    // Team
    $routes->post('add_team', 'Website::add_team');
    $routes->get('delete_team/(:num)', 'Website::delete_team/$1');

    // Portfolio
    $routes->post('add_portfolio', 'Website::add_portfolio');
    $routes->get('delete_portfolio/(:num)', 'Website::delete_portfolio/$1');

    // INBOX PESAN (Backend Admin View)
    // URL jadi: /website/contact
    $routes->get('contact', 'Contact::index'); 
    $routes->get('contact/delete/(:num)', 'Contact::delete/$1');
});

// Route Contact Frontend (Public)
$routes->post('contact/send', 'Contact::send');

// ALAT BANTU & DIAGNOSA
$routes->get('repair', 'Repair::index');
$routes->get('reset', 'Reset::index');
$routes->get('cek', 'Cek::index');
$routes->get('test-asset', 'TestAsset::index');

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php')) {
    require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}