<?php

declare(strict_types=1);

use Dotenv\Dotenv;

Dotenv::createImmutable(dirname(__DIR__))->safeLoad();

// Sur un hébergement mutualisé sans fichier .env ni variables d'environnement
// exposées à PHP, les secrets peuvent être placés dans config/secrets.php
// (fichier ignoré par Git, modèle : config/secrets.php.example).
$secrets = [];
$fichierSecrets = __DIR__ . '/secrets.php';
if (is_file($fichierSecrets)) {
    $charge = require $fichierSecrets;
    if (is_array($charge)) {
        $secrets = $charge;
    }
}

/*
 * Lecture d'une variable d'environnement, réservée aux fichiers de config/.
 *
 * Priorité : variables système/PaaS > $_ENV > config/secrets.php > défaut.
 * getenv() est nécessaire : selon « variables_order », ces variables peuvent
 * être absentes de $_ENV.
 */
return static function (string $nom, string $defaut = '') use ($secrets): string {
    $systeme = getenv($nom);
    if ($systeme !== false && $systeme !== '') {
        return $systeme;
    }

    if (isset($secrets[$nom]) && $secrets[$nom] !== '') {
        return (string) $secrets[$nom];
    }

    return (string) ($_ENV[$nom] ?? $defaut);
};
