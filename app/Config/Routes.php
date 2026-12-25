<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// "/" -> dashboard jika sudah login, kalau belum ke halaman login
$routes->get('/', 'Home::index');

// ---------------------------------------------------------------
// Halaman publik
// ---------------------------------------------------------------
$routes->group('', ['filter' => 'guest'], static function (RouteCollection $routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attempt');
});

$routes->get('lupa-password', 'Auth::lupaPassword');
$routes->post('lupa-password/pertanyaan', 'Auth::getPertanyaan');
$routes->post('lupa-password/reset', 'Auth::resetPassword');
$routes->get('logout', 'Auth::logout');

// ---------------------------------------------------------------
// Halaman yang wajib login
// ---------------------------------------------------------------
$routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('dashboard', 'Dashboard::index');

    // Siklus Tanam (musim tanam)
    $routes->get('siklus-tanam', 'SiklusTanam::index');
    $routes->post('siklus-tanam/create', 'SiklusTanam::create');
    $routes->post('siklus-tanam/update/(:num)', 'SiklusTanam::update/$1');
    $routes->post('siklus-tanam/selesai/(:num)', 'SiklusTanam::selesai/$1');
    $routes->post('siklus-tanam/delete/(:num)', 'SiklusTanam::delete/$1');

    // Catat Biaya
    $routes->get('catat-biaya', 'CatatBiaya::index');
    $routes->post('catat-biaya/create', 'CatatBiaya::create');
    $routes->post('catat-biaya/update/(:num)', 'CatatBiaya::update/$1');
    $routes->post('catat-biaya/delete/(:num)', 'CatatBiaya::delete/$1');

    // Stok Gudang
    $routes->get('stok-gudang', 'StokGudang::index');
    $routes->post('stok-gudang/create', 'StokGudang::create');
    $routes->post('stok-gudang/update/(:num)', 'StokGudang::update/$1');
    $routes->post('stok-gudang/delete/(:num)', 'StokGudang::delete/$1');

    // Penjualan
    $routes->get('penjualan', 'Penjualan::index');
    $routes->post('penjualan/create', 'Penjualan::create');
    $routes->post('penjualan/update/(:num)', 'Penjualan::update/$1');
    $routes->post('penjualan/delete/(:num)', 'Penjualan::delete/$1');

    // Laporan
    $routes->get('laporan', 'Laporan::index');

    // Profil & Pengaturan
    $routes->get('profil', 'Profil::index');
    $routes->post('profil/upload-foto', 'Profil::uploadFoto');

    $routes->get('pengaturan', 'Pengaturan::index');
    $routes->post('pengaturan/update-nama', 'Pengaturan::updateNama');
    $routes->post('pengaturan/update-password', 'Pengaturan::updatePassword');
    $routes->post('pengaturan/update-keamanan', 'Pengaturan::updateKeamanan');
});