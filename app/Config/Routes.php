<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Admin\Dashboard;
use App\Controllers\Admin\Users;


/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'Home::index');
$routes->resource('listings', ['controller' => 'Listings']);
$routes->resource('users', ['controller' => 'Users']);
$routes->resource('categories',['controller' => 'Categories']);


// ADMIN ROUTES

$routes->get('admin/login', 'Admin\Auth::login');
$routes->post('admin/login', 'Admin\Auth::authenticate');
$routes->get('admin/logout', 'Admin\Auth::logout');

$routes->group('admin',  function($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->resource('listings', ['controller'=> 'Admin\Listings']);
    $routes->resource('users', ['controller' => 'Admin\Users']);
    $routes->get('reports', 'Admin\Reports::index');
    $routes->get('categories', 'Admin\Categories::index');
    $routes->get('messages', 'Admin\Messages::index');
});