<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

require dirname(__DIR__) . '/config/database.php';

use App\Model\Salle;
use App\Model\SalleImage;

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

// Visuels locaux embarqués dans l'image : galeries multi-angles proposées par défaut
// lors d'une première installation ou lorsque la base n'a pas encore de galerie.
$galeries = [
    'Amphithéâtre A' => [
        '/assets/catalogue-amphitheatre.jpg',
    ],
    'Salle B12' => [
        '/assets/catalogue-cours.jpg',
        '/assets/catalogue-cours-2.jpg',
    ],
    'Laboratoire Chimie' => [
        '/assets/catalogue-laboratoire.jpg',
    ],
    'Salle Informatique 1' => [
        '/assets/catalogue-informatique.jpg',
        '/assets/catalogue-informatique-2.jpg',
        '/assets/catalogue-informatique-3.jpg',
        '/assets/catalogue-dev-web.jpg',
    ],
    'Salle de réunion' => [
        '/assets/catalogue-reunion.jpg',
    ],
];

try {
    $connexion = Salle::query()->getConnection();

    // Lancé à chaque démarrage du conteneur : ne rien recréer si des salles
    // existent déjà, elles ont pu être renommées depuis l'administration.
    if (!Salle::query()->exists()) {
        // Tout ou rien : un ajout partiel ne serait jamais complété ensuite.
        $connexion->transaction(static function () use ($salles): void {
            foreach ($salles as $donnees) {
                Salle::create($donnees);
            }
        });

        foreach ($salles as $donnees) {
            echo 'Salle créée : ' . $donnees['nom'] . PHP_EOL;
        }
    } else {
        echo 'Des salles existent déjà : aucune salle initiale ajoutée.' . PHP_EOL;
    }

    // Compléter uniquement les galeries absentes des salles initiales, sans jamais
    // écraser les photos choisies par l'administrateur.
    $sallesInitiales = Salle::query()
        ->whereIn('nom', array_column($salles, 'nom'))
        ->get();

    foreach ($sallesInitiales as $salle) {
        $images = $galeries[(string) $salle->nom] ?? [];
        if ($images === [] || SalleImage::query()->where('salle_id', $salle->id)->exists()) {
            continue;
        }

        $connexion->transaction(static function () use ($salle, $images): void {
            if (!is_string($salle->image) || $salle->image === '') {
                $salle->image = $images[0];
                $salle->save();
            }

            foreach ($images as $position => $chemin) {
                SalleImage::query()->create([
                    'salle_id' => $salle->id,
                    'chemin' => $chemin,
                    'position' => $position + 1,
                ]);
            }
        });

        echo 'Galerie créée : ' . count($images) . ' images pour ' . $salle->nom . PHP_EOL;
    }
} catch (\PDOException $exception) {
    fwrite(STDERR, 'Erreur de base de données : ' . $exception->getMessage() . PHP_EOL);

    exit(1);
}
