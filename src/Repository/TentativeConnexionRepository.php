<?php

namespace App\Repository;

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Query\Builder;

class TentativeConnexionRepository implements TentativeConnexionRepositoryInterface
{
    public function compter(string $cle, int $maximum, int $dureeSecondes, int $maintenant): int
    {
        $this->table()->where('expire_le', '<=', $maintenant)->delete();

        $this->table()->insertOrIgnore([
            'cle' => $cle,
            'nombre' => 0,
            'expire_le' => $maintenant + $dureeSecondes,
        ]);

        // Contrôle et incrément en une seule requête : des essais envoyés en
        // parallèle ne peuvent pas dépasser le maximum.
        $permise = $this->table()
            ->where('cle', $cle)
            ->where('nombre', '<', $maximum)
            ->increment('nombre') === 1;

        if ($permise) {
            return 0;
        }

        $expireLe = (int) $this->table()->where('cle', $cle)->value('expire_le');

        return max(1, $expireLe - $maintenant);
    }

    public function effacer(string $cle): void
    {
        $this->table()->where('cle', $cle)->delete();
    }

    private function table(): Builder
    {
        return Capsule::table('tentatives_connexion');
    }
}
