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
$routes->get('listing/(:num)', 'User\Home::detailListing/$1');
// $routes->get('dashboard', 'User\Dashboard::index');

$routes->group('user', ['filter' => 'login'], function ($routes) {
    $routes->get('dashboard', 'User\ProfileUser::dashboard');
    $routes->get('profile_account', 'User\ProfileUser::accountDetails');
    $routes->post('update_profile', 'User\ProfileUser::updateProfile');

    $routes->get('add_listing', 'User\ManageListing::addListing');

    // Separate routes for animal and product listings
    $routes->get('add_animal_listing', 'User\ManageListing::addAnimalListing');
    $routes->post('store_animal_listing', 'User\ManageListing::storeAnimalListing');

    $routes->get('add_product_listing', 'User\ManageListing::addProductListing');
    $routes->post('store_product_listing', 'User\ManageListing::storeProductListing');

    $routes->get('edit_listing/(:num)', 'User\ManageListing::editListing/$1');
    $routes->post('edit_listing/(:num)', 'User\ManageListing::updateListing/$1');
    $routes->get('delete_listing/(:num)', 'User\ManageListing::deleteListing/$1');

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
