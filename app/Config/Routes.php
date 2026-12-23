<?php

use App\Filters\AuthFilter;
use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Login
$routes->get('/', 'Auth::index', ['filter' => 'csrf']);
$routes->post('login', 'Auth::login', ['filter' => 'csrf']);

// Pages that need login
$routes->group('', ['filter' => [AuthFilter::class, 'csrf']], static function ($routes) {
    $routes->post('logout', 'Auth::logout');

    $routes->get('records', 'Records::index');
    $routes->get('records/add', 'Records::add');
    $routes->post('records/save', 'Records::save');
    $routes->post('records/delete/(:num)', 'Records::delete/$1');

    $routes->get('password', 'Password::index');
    $routes->post('password', 'Password::update');
});
