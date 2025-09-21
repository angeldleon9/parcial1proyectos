<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('integrantes', 'IntegrantesController::index');
$routes->get('integrantes/create', 'IntegrantesController::create');
$routes->post('integrantes/store', 'IntegrantesController::store');
$routes->get('integrantes/edit/(:num)', 'IntegrantesController::edit/$1');
$routes->post('integrantes/update/(:num)', 'IntegrantesController::update/$1');
$routes->post('integrantes/delete/(:num)', 'IntegrantesController::delete/$1');