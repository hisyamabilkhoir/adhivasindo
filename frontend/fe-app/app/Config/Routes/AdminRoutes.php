<?php
if (session()->get('logged_in_admin') == null) {
    $routes->get("app-admin/(:any)", "AdminController::dashboard", ['filter' => 'login_admin']);
}

if (session()->get('logged_in_admin')) {
    $routes->get("app-admin", "AdminController::login", ['filter' => 'logout_admin']);
}
$routes->get('app-admin/dashboard', 'AdminController::dashboard');
$routes->get('app-admin/classes', 'AdminController::classes');
$routes->get('app-admin/moduls', 'AdminController::moduls');
$routes->get('app-admin/schedules', 'AdminController::schedules');
$routes->get('app-admin/reports', 'AdminController::reports');
$routes->get('app-admin/profile', 'AdminController::profile');
$routes->get('app-admin/students', 'AdminController::students');
$routes->get('app-admin/mentors', 'AdminController::mentors');
