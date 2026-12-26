<?php

require_once dirname(__DIR__) . '/vendor/autoload.php';

require dirname(__DIR__) . '/config/database.php';

use App\Model\Salle;

$salles = [
    [
        'nom' => 'Amphithéâtre A',
        'batiment' => 'Bâtiment A',
        'capacite' => 250,
        'type' => 'amphitheatre',
        'active' => true,
    ],
    [
        'nom' => 'Salle B12',
        'batiment' => 'Bâtiment B',
        'capacite' => 40,
        'type' => 'cours',
        'active' => true,
    ],
    [
        'nom' => 'Laboratoire Chimie',
        'batiment' => 'Bâtiment C',
        'capacite' => 24,
        'type' => 'laboratoire',
        'active' => true,
    ],
    [
        'nom' => 'Salle Informatique 1',
        'batiment' => 'Bâtiment D',
        'capacite' => 30,
        'type' => 'informatique',
        'active' => true,
    ],
    [
        'nom' => 'Salle de réunion',
        'batiment' => 'Bâtiment E',
        'capacite' => 12,
        'type' => 'reunion',
        'active' => true,
    ],
];

try {
    // Lancé à chaque démarrage du conteneur : ne rien recréer si des salles
    // existent déjà, elles ont pu être renommées depuis l'administration.
    if (Salle::query()->exists()) {
        echo 'Des salles existent déjà : aucune salle initiale ajoutée.' . PHP_EOL;

        exit(0);
    }

    // Tout ou rien : un ajout partiel ne serait jamais complété ensuite.
    Salle::query()->getConnection()->transaction(static function () use ($salles): void {
        foreach ($salles as $donnees) {
            Salle::create($donnees);
        }
    });

    foreach ($salles as $donnees) {
        echo 'Salle créée : ' . $donnees['nom'] . PHP_EOL;
    }
} catch (\PDOException $exception) {
    fwrite(STDERR, 'Erreur de base de données : ' . $exception->getMessage() . PHP_EOL);

    exit(1);
}
