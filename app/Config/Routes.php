<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Login routes: App controller uses a generic failure message (no user enumeration).
service('auth')->routes($routes, ['except' => ['register', 'magic-link', 'login']]);
$routes->group('/', ['namespace' => 'App\Controllers'], static function (RouteCollection $routes) {
    $routes->get('login', 'LoginController::loginView', ['as' => 'login']);
    $routes->post('login', 'LoginController::loginAction');
});

// -----------------------------------------------
// Protected routes — must be logged in
// -----------------------------------------------
$routes->group('', ['filter' => 'session'], function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('profile', 'ProfileController::index');
    $routes->get('settings', 'SettingsController::index');
});

// -----------------------------------------------
// Admin only — must be in 'admin' group
// -----------------------------------------------
$routes->group('admin', ['filter' => ['session', 'group:admin']], function ($routes) {
    $routes->get('/', 'Admin\Dashboard::index', ['as' => 'admin.dashboard']);
    $routes->get('devices', 'Admin\Devices::index', ['as' => 'admin.devices']);
    $routes->get('devices/new', 'Admin\Devices::newForm', ['as' => 'admin.devices.new']);
    $routes->post('devices', 'Admin\Devices::create', ['as' => 'admin.devices.create']);
    $routes->get('devices/(:num)/edit', 'Admin\Devices::edit/$1', ['as' => 'admin.devices.edit']);
    $routes->post('devices/(:num)', 'Admin\Devices::update/$1', ['as' => 'admin.devices.update']);
    $routes->post('devices/(:num)/delete', 'Admin\Devices::delete/$1', ['as' => 'admin.devices.delete']);
});
