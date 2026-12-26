<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

// Table créée par chaque migration : une table déjà présente est ignorée,
// le script peut donc être relancé sans erreur.
$migrations = [
    'salles' => '001_create_salles_table.php',
    'reservations' => '002_create_reservations_table.php',
    'utilisateurs' => '003_create_utilisateurs_table.php',
];

// Migrations additionnelles (idempotentes) exécutées après les créations de tables.
$migrationsAdditionnelles = [
    '004_add_role_user_fields.php',
    '005_add_image_to_salles.php',
    '006_create_salle_images_table.php',
    '007_create_tentatives_connexion_table.php',
];

try {
    $capsule = require dirname(__DIR__) . '/config/database.php';
    $schema = $capsule->getConnection()->getSchemaBuilder();

    foreach ($migrations as $table => $fichier) {
        if ($schema->hasTable($table)) {
            echo "Déjà présente : {$table}" . PHP_EOL;

            continue;
        }

        (require __DIR__ . '/migrations/' . $fichier)->up($capsule);

        echo "Table créée : {$table}" . PHP_EOL;
    }

    foreach ($migrationsAdditionnelles as $fichier) {
        (require __DIR__ . '/migrations/' . $fichier)->up($capsule);
        echo "Migration appliquée : {$fichier}" . PHP_EOL;
    }
} catch (\PDOException $exception) {
    fwrite(STDERR, 'Erreur de base de données : ' . $exception->getMessage() . PHP_EOL);

    exit(1);
}
