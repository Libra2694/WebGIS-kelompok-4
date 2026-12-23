<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->setautoRoute(true);

$routes->get('/', 'Home::index');
