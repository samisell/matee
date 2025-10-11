<?php

/** @var App\Core\Router $router */

// Public Routes
$router->get('', 'PageController@home');
$router->get('pages/gallery.php', 'PageController@gallery'); // Temporary for existing links
$router->get('pages/pricing.php', 'PageController@pricing'); // Temporary for existing links
$router->get('faq', 'PageController@faq');
$router->get('instructions', 'PageController@instructions');
$router->get('pages/contact.php', 'PageController@contact'); // Temporary for existing links

// Authentication Routes
$router->get('login', 'AuthController@showLoginForm');
$router->post('login', 'AuthController@login');
$router->get('register', 'AuthController@showRegistrationForm');
$router->post('register', 'AuthController@register');
$router->get('logout', 'AuthController@logout');

// Authenticated Routes
$router->get('dashboard', 'DashboardController@user');