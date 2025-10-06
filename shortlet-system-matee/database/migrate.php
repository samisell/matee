<?php

require __DIR__ . '/../bootstrap/app.php';

// Run migrations
$migrationFiles = glob(__DIR__ . '/migrations/*.php');

foreach ($migrationFiles as $file) {
    require_once $file;
    $className = pathinfo($file, PATHINFO_FILENAME);
    // remove timestamp from class name
    $className = substr($className, 17);
    $className = str_replace('_', ' ', $className);
    $className = ucwords($className);
    $className = str_replace(' ', '', $className);
    $migration = new $className;
    $migration->up();
}

echo "Migrations complete!\n";