<?php

declare(strict_types=1);

use Dotenv\Dotenv;

Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

/*
 * Lecture d'une variable d'environnement, réservée aux fichiers de config/.
 *
 * Une variable définie par le système (Docker, shell) est prioritaire sur le
 * fichier .env. getenv() est nécessaire : selon la directive PHP
 * « variables_order », ces variables peuvent être absentes de $_ENV.
 */
return static function (string $nom, string $defaut = ''): string {
    $systeme = getenv($nom);

    return $systeme !== false ? $systeme : (string) ($_ENV[$nom] ?? $defaut);
};
