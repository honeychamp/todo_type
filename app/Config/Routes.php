<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Todo::index');
$routes->post('todo/add', 'Todo::add');
$routes->post('todo/toggle/(:num)', 'Todo::toggle/$1');
$routes->post('todo/delete/(:num)', 'Todo::delete/$1');
