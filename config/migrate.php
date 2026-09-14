<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

$capsule = require_once dirname(__DIR__) . '/config/database.php';

$migrationsPath = __DIR__ . '/migrations';

$files = [
    '001_create_salles_table.php',
    '002_create_reservations_table.php',
];

foreach ($files as $file) {
    echo "Migration : $file\n";

    $migration = require $migrationsPath . '/' . $file;
    $migration->up($capsule);

    echo "OK\n";
}

echo "Toutes les migrations ont été exécutées.\n";