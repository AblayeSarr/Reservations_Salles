<?php

use Illuminate\Database\Capsule\Manager as Capsule;

$env = require __DIR__ . '/env.php';

$capsule = new Capsule();

$config = [
    'driver' => $env('DB_DRIVER', 'mysql'),
    'host' => $env('DB_HOST', '127.0.0.1'),
    'port' => $env('DB_PORT', '3306'),
    'database' => $env('DB_DATABASE', 'reservation_salles'),
    'username' => $env('DB_USERNAME', 'root'),
    'password' => $env('DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'foreign_key_constraints' => true,
];

// Connexion TLS vers une base MySQL managée : définir DB_SSL_CA avec le chemin
// du certificat d'autorité (ex. /etc/ssl/certs/ca-certificates.crt).
$sslCa = $env('DB_SSL_CA');
if ($sslCa !== '') {
    $config['options'] = [
        PDO::MYSQL_ATTR_SSL_CA => $sslCa,
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => filter_var($env('DB_SSL_VERIFY', 'true'), FILTER_VALIDATE_BOOL),
    ];
}

$capsule->addConnection($config);

$capsule->setAsGlobal();
$capsule->bootEloquent();

return $capsule;
