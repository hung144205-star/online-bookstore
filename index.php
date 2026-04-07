<?php
require_once 'config/config.php';
require_once 'core/helpers.php';
require_once 'core/App.php';

// Start session
session_start();

// Initialize router and register routes
require_once 'core/Router.php';

// Register routes for home page
Router::get('/', 'HomeController@index');

// Register routes for authentication
Router::get('/login', 'AuthController@loginForm');
Router::post('/login', 'AuthController@login');
Router::get('/register', 'AuthController@registerForm');
Router::post('/register', 'AuthController@register');
Router::post('/logout', 'AuthController@logout');
Router::get('/forgot-password', 'AuthController@forgotPasswordForm');
Router::post('/forgot-password', 'AuthController@forgotPassword');
Router::get('/profile', 'AuthController@profile');
Router::post('/profile/update', 'AuthController@updateProfile');
Router::post('/profile/change-password', 'AuthController@changePassword');

// Register routes for books (user)
Router::get('/books', 'BookController@index');
Router::get('/books/{id}', 'BookController@detail');
Router::get('/search', 'BookController@search');

// Register routes for cart
Router::get('/cart', 'CartController@index');
Router::post('/cart/add', 'CartController@add');
Router::post('/cart/update', 'CartController@update');
Router::post('/cart/remove', 'CartController@remove');

// Register routes for order
Router::get('/checkout', 'OrderController@checkout');
Router::post('/order/place', 'OrderController@place');
Router::get('/order/success/{id}', 'OrderController@success');
Router::get('/orders', 'OrderController@history');
Router::get('/orders/{id}', 'OrderController@detail');

// Register routes for admin dashboard
Router::get('/admin', 'Admin\AdminDashboardController@index');

// Register routes for admin orders
Router::get('/admin/orders', 'Admin\AdminOrderController@index');
Router::get('/admin/orders/{id}', 'Admin\AdminOrderController@detail');
Router::post('/admin/orders/status', 'Admin\AdminOrderController@updateStatus');

// Register routes for admin books
Router::get('/admin/books', 'Admin\AdminBookController@index');
Router::get('/admin/books/search', 'Admin\AdminBookController@searchApi');
Router::get('/admin/books/import', 'Admin\AdminBookController@importForm');
Router::post('/admin/books/import', 'Admin\AdminBookController@import');
Router::get('/admin/books/edit/{id}', 'Admin\AdminBookController@editForm');
Router::post('/admin/books/edit/{id}', 'Admin\AdminBookController@edit');
Router::post('/admin/books/delete/{id}', 'Admin\AdminBookController@delete');

// Register routes for admin categories
Router::get('/admin/categories', 'Admin\AdminCategoryController@index');
Router::post('/admin/categories/create', 'Admin\AdminCategoryController@create');
Router::post('/admin/categories/edit/{id}', 'Admin\AdminCategoryController@edit');
Router::post('/admin/categories/delete/{id}', 'Admin\AdminCategoryController@delete');

// Initialize and run the application
$app = new App();
$app->run();
