<?php

require __DIR__ . '/../bootstrap/app.php';

require_once __DIR__ . '/seeds/PropertySeeder.php';

$seeder = new PropertySeeder();
$seeder->run();

echo "Seeding complete!\n";