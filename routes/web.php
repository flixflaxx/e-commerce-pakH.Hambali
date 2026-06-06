<?php

use App\core\Router;

// Auth
Router::get('/login',    'App\controllers\AuthController', 'showLogin');
Router::post('/login',   'App\controllers\AuthController', 'login');
Router::get('/register', 'App\controllers\AuthController', 'showRegister');
Router::post('/register','App\controllers\AuthController', 'register');
Router::post('/logout',  'App\controllers\AuthController', 'logout');

// Ongkir API
Router::get('/api/provinces',              'App\controllers\ShippingController', 'provinces');
Router::get('/api/cities/{provinceId}',    'App\controllers\ShippingController', 'cities');
Router::post('/api/shipping-cost',         'App\controllers\ShippingController', 'cost');
Router::get('/',                    'App\controllers\HomeController', 'index');
Router::get('/products',            'App\controllers\ProductController', 'index');
Router::get('/products/{id}',       'App\controllers\ProductController', 'show');

// Cart
Router::get('/cart',         'App\controllers\CartController', 'index');
Router::post('/cart/add',    'App\controllers\CartController', 'add');
Router::post('/cart/update', 'App\controllers\CartController', 'update');
Router::post('/cart/remove', 'App\controllers\CartController', 'remove');

// Checkout API
Router::post('/api/payment-methods', 'App\controllers\OrderController', 'paymentMethods');

// Orders
Router::get('/checkout',                    'App\controllers\OrderController', 'checkout');
Router::post('/orders',                     'App\controllers\OrderController', 'store');
Router::get('/orders/confirm/{code}',       'App\controllers\OrderController', 'confirm');
Router::post('/orders/{code}/pay',          'App\controllers\OrderController', 'pay');
Router::get('/orders/history',              'App\controllers\OrderController', 'history');
Router::get('/orders/{id}',                 'App\controllers\OrderController', 'show');
Router::post('/payment/callback',           'App\controllers\OrderController', 'paymentCallback');
Router::get('/payment/check/{code}',        'App\controllers\OrderController', 'checkPayment');

// Admin
Router::get('/admin/dashboard',                    'App\controllers\admin\DashboardController', 'index');
Router::get('/admin/products',                     'App\controllers\admin\ProductController', 'index');
Router::get('/admin/products/create',              'App\controllers\admin\ProductController', 'create');
Router::post('/admin/products',                    'App\controllers\admin\ProductController', 'store');
Router::get('/admin/products/{id}/edit',           'App\controllers\admin\ProductController', 'edit');
Router::post('/admin/products/{id}/update',        'App\controllers\admin\ProductController', 'update');
Router::post('/admin/products/{id}/delete',        'App\controllers\admin\ProductController', 'destroy');
Router::get('/admin/orders',                       'App\controllers\admin\OrderController', 'index');
Router::get('/admin/orders/{id}',                  'App\controllers\admin\OrderController', 'show');
Router::post('/admin/orders/{id}/status',          'App\controllers\admin\OrderController', 'updateStatus');

// Admin - Users
Router::get('/admin/users',                        'App\controllers\admin\UserController', 'index');
Router::post('/admin/users/{id}/role',             'App\controllers\admin\UserController', 'updateRole');
Router::post('/admin/users/{id}/delete',           'App\controllers\admin\UserController', 'destroy');

// Admin - Reports
Router::get('/admin/reports',                      'App\controllers\admin\ReportController', 'index');
Router::get('/admin/reports/export',               'App\controllers\admin\ReportController', 'export');

// Admin - API (real-time polling)
Router::get('/admin/api/stats',                    'App\controllers\admin\ApiController', 'stats');
Router::get('/admin/api/orders',                   'App\controllers\admin\ApiController', 'orders');
Router::get('/admin/api/order/{id}/status',        'App\controllers\admin\ApiController', 'orderStatus');
