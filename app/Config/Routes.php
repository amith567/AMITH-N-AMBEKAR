<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'News::index');
$routes->get('login', 'News::login');
$routes->get('signup', 'News::signup');