<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth routes (no filter)
$routes->get('/', 'Auth\\LoginController::index');
$routes->get('/auth/login', 'Auth\\LoginController::index');
$routes->post('/auth/login', 'Auth\\LoginController::store');
$routes->get('/auth/register', 'Auth\\RegisterController::index');
$routes->post('/auth/register', 'Auth\\RegisterController::store');
$routes->post('/auth/logout', 'Auth\\LoginController::logout');
$routes->get('/auth/logout', 'Auth\\LoginController::logout');

// Client routes (require login, not admin)
$routes->group('front', ['filter' => 'client'], static function ($routes) {
    $routes->get('account', 'Front\\AccountController::index');
    $routes->post('account/update-nom', 'Front\\AccountController::updateNom');

    $routes->get('credit', 'Front\\CreditController::index');
    $routes->post('credit/recharge', 'Front\\CreditController::recharge');

    $routes->get('health', 'Front\\HealthController::index');
    $routes->post('health', 'Front\\HealthController::save');
    $routes->post('health/imc', 'Front\\HealthController::computeImc');

    $routes->get('program', 'Front\\ProgramController::index');
    $routes->post('wallet/recharge', 'Front\\ProgramController::rechargeWallet');
    $routes->post('program/gold', 'Front\\ProgramController::buyGold');
    $routes->get('program/pdf', 'Front\\ProgramController::exportPdf');
    $routes->get('program/pdf-advanced', 'Front\\ProgramControllerV2::exportPdfAdvanced');
});

// Admin routes (require admin role)
$routes->group('back', ['filter' => 'admin'], static function ($routes) {
    $routes->get('dashboard', 'Back\\DashboardController::index');

    $routes->get('regimes', 'Back\\RegimeController::index');
    $routes->post('regimes/create', 'Back\\RegimeController::create');
    $routes->post('regimes/delete/(:num)', 'Back\\RegimeController::delete/$1');

    $routes->get('sports', 'Back\\SportController::index');
    $routes->post('sports/create', 'Back\\SportController::create');
    $routes->post('sports/delete/(:num)', 'Back\\SportController::delete/$1');

    $routes->get('wallet', 'Back\\WalletController::index');
    $routes->post('wallet/create', 'Back\\WalletController::create');
});

// Backward compatibility redirects
