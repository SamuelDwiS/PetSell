<?php

use CodeIgniter\Router\RouteCollection;
use app\Controllers\AuthController;
use App\Controllers\Admin\Dashboard;
use App\Controllers\Admin\Users;


/**
 * @var RouteCollection $routes
 */
// User Routes
$routes->get('/', 'User\Home::index');
// $routes->get('dashboard', 'User\Dashboard::index');

$routes->group('user', ['filter' => 'login'], function ($routes) {
    $routes->get('dashboard','User\ProfileUser::dashboard');
    $routes->get('profile_account', 'User\ProfileUser::accountDetails');
    $routes->post('update_profile', 'User\ProfileUser::updateProfile');


    // $routes->presenter('profile', ['controller' => 'User\ProfileUser']);
    // $routes->resource('listings', ['controller' => 'User\ManageListings']);
    // $routes->resource('users', ['controller' => 'Users']);
    // $routes->resource('categories', ['controller' => 'Categories']);
});



// ADMIN ROUTES

$routes->group('admin', ['filter' => 'login'], function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index');
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->resource('listings', ['controller' => 'Admin\Listings']);
    $routes->resource('users', ['controller' => 'Admin\Users']);
    $routes->get('reports', 'Admin\Reports::index');
    $routes->get('categories', 'Admin\Categories::index');
    $routes->get('messages', 'Admin\Messages::index');
});
