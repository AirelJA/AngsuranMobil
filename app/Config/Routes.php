<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', function() {
    return redirect()->to('index.php/kredit');
});
$routes->get('kredit', 'AngsuranMobilController::index');
$routes->get('kredit/show/(:segment)', 'AngsuranMobilController::show/$1');
// $routes->get('kredit/seed', 'angsuranmobilcontroller::seed');
