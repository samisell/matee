<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../vendor/illuminate/support/helpers.php';
require_once __DIR__ . '/../app/Helpers/functions.php';

use Illuminate\Database\Capsule\Manager as Capsule;

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../', '.env');
$dotenv->load();

// Set up database connection
$capsule = new Capsule;

$connectionConfig = [
    'driver'    => $_ENV['DB_CONNECTION'] ?? 'mysql',
    'charset'   => 'utf8',
    'collation' => 'utf8_unicode_ci',
    'prefix'    => '',
];

if (($_ENV['DB_CONNECTION'] ?? 'mysql') === 'sqlite') {
    $connectionConfig['database'] = __DIR__ . '/../' . $_ENV['DB_DATABASE'];
    $connectionConfig['foreign_key_constraints'] = true;
} else {
    $connectionConfig['host'] = $_ENV['DB_HOST'] ?? '127.0.0.1';
    $connectionConfig['port'] = $_ENV['DB_PORT'] ?? '3306';
    $connectionConfig['database'] = $_ENV['DB_DATABASE'] ?? 'forge';
    $connectionConfig['username'] = $_ENV['DB_USERNAME'] ?? 'forge';
    $connectionConfig['password'] = $_ENV['DB_PASSWORD'] ?? '';
}

$capsule->addConnection($connectionConfig);

$capsule->setAsGlobal();
$capsule->bootEloquent();