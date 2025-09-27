<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Routes for Index controller
$routes->get('/', 'Index::index');

// Routes for Users controller
$routes->get('users', 'Users::index');
$routes->get('product', 'Product::index');
$routes->get('product/add', 'Product::add');
$routes->get('product/view/(:num)', 'Product::view/$1');
$routes->get('product/edit/(:num)', 'Product::edit/$1');
