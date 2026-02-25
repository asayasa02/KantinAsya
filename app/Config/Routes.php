<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// === PUBLIC ROUTES ===
$routes->get('/', 'Home::index');
$routes->get('/menu', 'Home::menu');
$routes->get('/menu/(:num)', 'Home::detail/$1');

// === AUTH ROUTES ===
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::loginProcess');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::registerProcess');
$routes->get('/logout', 'AuthController::logout');

// === SISWA ROUTES (butuh login) ===
$routes->group('', ['filter' => 'auth'], function ($routes) {
    // Keranjang
    $routes->get('cart', 'CartController::index');
    $routes->post('cart/add', 'CartController::add');
    $routes->post('cart/update/(:num)', 'CartController::update/$1');
    $routes->get('cart/remove/(:num)', 'CartController::remove/$1');

    // Checkout & Pesanan
    $routes->get('checkout', 'OrderController::checkout');
    $routes->post('checkout/process', 'OrderController::processCheckout');
    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::detail/$1');
});

// === PENJUAL ROUTES ===
$routes->group('seller', ['filter' => 'role:penjual'], function ($routes) {
    // Dashboard Penjual
    $routes->get('/', 'SellerController::index');

    // CRUD Produk
    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->get('products/delete/(:num)', 'ProductController::delete/$1');

    // Kelola Pesanan
    $routes->get('orders', 'SellerController::orders');
    $routes->get('orders/(:num)', 'SellerController::orderDetail/$1');
    $routes->post('orders/update-status/(:num)', 'SellerController::updateStatus/$1');
});