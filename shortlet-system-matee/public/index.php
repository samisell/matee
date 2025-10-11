<?php

// Bootstrap the application
require_once __DIR__ . '/../bootstrap/app.php';

use App\Core\Router;

// Parse the incoming request URI
$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// Load the routes and direct the request
Router::load(__DIR__ . '/../routes/web.php')
    ->direct($uri, $_SERVER['REQUEST_METHOD']);