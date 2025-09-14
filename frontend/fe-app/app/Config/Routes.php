<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');
$routes->post('/process-login', 'AuthController::process_login');
$routes->get('/register', 'AuthController::register');
$routes->post('/process-register', 'AuthController::process_register');
$routes->get('/logout', 'AuthController::logout');

require "Routes/AdminRoutes.php";
