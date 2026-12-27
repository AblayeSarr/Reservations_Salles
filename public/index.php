<?php

declare(strict_types=1);

// Derrière un reverse proxy (Render, Fly.io, Railway...), HTTPS est terminé
// en amont : on se fie donc aussi à X-Forwarded-Proto pour les cookies sécurisés.
$proxyProto = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
$estHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || str_contains($proxyProto, 'https')
    || !empty($_SERVER['HTTP_X_FORWARDED_SSL']);

session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => $estHttps,
    'use_strict_mode' => true,
]);

use App\Application;
use DI\ContainerBuilder;

require dirname(__DIR__) . '/vendor/autoload.php';

$builder = new ContainerBuilder();
$builder->addDefinitions(
    require dirname(__DIR__) . '/config/container.php'
);

// Avec le serveur PHP intégré (développement local), le front controller agit aussi de
// routeur : laisser le serveur servir directement les fichiers statiques existants.
$cheminRequis = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (is_string($cheminRequis) && $cheminRequis !== '/' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    $racine = realpath(__DIR__);
    $fichier = realpath(__DIR__ . '/' . ltrim(rawurldecode($cheminRequis), '/'));

    if (
        $racine !== false
        && $fichier !== false
        && str_starts_with($fichier, $racine . DIRECTORY_SEPARATOR)
        && is_file($fichier)
    ) {
        return false;
    }
}

$container = $builder->build();
$application = $container->get(Application::class);
$application->run();
