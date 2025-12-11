<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Authentication Routes
$routes->group('auth', function($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::attemptLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::attemptRegister');
    $routes->get('logout', 'Auth::logout');
});

// Admin Routes
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('pengiriman', 'Admin\Pengiriman::index');
    $routes->get('pengiriman/detail/(:num)', 'Admin\Pengiriman::detail/$1');
    $routes->post('pengiriman/update-status', 'Admin\Pengiriman::updateStatus');
    $routes->get('kurir', 'Admin\Kurir::index');
    $routes->post('kurir/add', 'Admin\Kurir::add');
    $routes->post('kurir/edit/(:num)', 'Admin\Kurir::edit/$1');
    $routes->post('kurir/delete/(:num)', 'Admin\Kurir::delete/$1');
    $routes->get('laporan', 'Admin\Laporan::index');
    $routes->post('laporan/generate', 'Admin\Laporan::generate');
});

// Pengirim Routes
$routes->group('pengirim', ['filter' => 'auth:pengirim'], function($routes) {
    $routes->get('dashboard', 'Pengirim\Dashboard::index');
    $routes->get('pengiriman', 'Pengirim\Pengiriman::index');
    $routes->get('pengiriman/buat', 'Pengirim\Pengiriman::create');
    $routes->post('pengiriman/simpan', 'Pengirim\Pengiriman::store');
    $routes->get('pengiriman/detail/(:num)', 'Pengirim\Pengiriman::detail/$1');
    $routes->get('tracking/(:segment)', 'Pengirim\Tracking::index/$1');
});

// Kurir Routes
$routes->group('kurir', ['filter' => 'auth:kurir'], function($routes) {
    $routes->get('dashboard', 'Kurir\Dashboard::index');
    $routes->get('pengiriman', 'Kurir\Pengiriman::index');
    $routes->post('pengiriman/ambil/(:num)', 'Kurir\Pengiriman::ambil/$1');
    $routes->post('pengiriman/update-status', 'Kurir\Pengiriman::updateStatus');
    $routes->get('riwayat', 'Kurir\Riwayat::index');
});

// Public Tracking
$routes->get('tracking', 'Tracking::index');
$routes->post('tracking/cari', 'Tracking::cari');
