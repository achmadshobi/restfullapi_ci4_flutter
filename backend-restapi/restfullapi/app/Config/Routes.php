<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ✅ Handle CORS preflight (OPTIONS) untuk semua endpoint api/*
$routes->options('api/(:any)', function () {
    return service('response')->setStatusCode(200);
});

$routes->group('api', function($routes) {
    $routes->get('products', 'Api\Products::index');
    $routes->get('products/(:num)', 'Api\Products::show/$1');
    $routes->post('products', 'Api\Products::create');
    $routes->put('products/(:num)', 'Api\Products::update/$1');
    $routes->delete('products/(:num)', 'Api\Products::delete/$1');
});

$routes->get('/', 'Home::index');
