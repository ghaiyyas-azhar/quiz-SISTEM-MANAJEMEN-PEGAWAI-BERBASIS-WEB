<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'AuthController::login');
$routes->post('/process-login', 'AuthController::process');
$routes->get('/logout', 'AuthController::logout');
//$routes->get('/dashboard', 'DashboardController::index');
$routes->group('', ['filter' => 'auth'], function($routes){

    $routes->get('dashboard', 'DashboardController::index');
    $routes->get('profile', 'ProfileController::index');

});
$routes->group('departments', ['filter' => ['auth','admin']], function($routes){

    $routes->get('', 'DepartmentController::index');
    $routes->get('create', 'DepartmentController::create');
    $routes->post('store', 'DepartmentController::store');
    $routes->get('edit/(:num)', 'DepartmentController::edit/$1');
    $routes->post('update/(:num)', 'DepartmentController::update/$1');
    $routes->get('delete/(:num)', 'DepartmentController::delete/$1');

});
$routes->group('employees',['filter'=>['auth','admin']],function($routes){

    $routes->get('', 'EmployeeController::index');
    $routes->get('create', 'EmployeeController::create');
    $routes->post('store', 'EmployeeController::store');
    $routes->get('delete/(:num)', 'EmployeeController::delete/$1');
    $routes->get('edit/(:num)', 'EmployeeController::edit/$1');
    $routes->post('update/(:num)', 'EmployeeController::update/$1');

});
$routes->get('/profile', 'ProfileController::index',['filter'=>'auth']);
$routes->group('positions', ['filter' => ['auth','admin']], function($routes){

    $routes->get('', 'PositionController::index');
    $routes->get('create', 'PositionController::create');
    $routes->post('store', 'PositionController::store');

    $routes->get('edit/(:num)', 'PositionController::edit/$1');
    $routes->post('update/(:num)', 'PositionController::update/$1');

    $routes->get('delete/(:num)', 'PositionController::delete/$1');

});