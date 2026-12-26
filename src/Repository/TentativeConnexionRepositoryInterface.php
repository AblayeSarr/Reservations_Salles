<?php

namespace App\Repository;

interface TentativeConnexionRepositoryInterface
{
    /**
     * Compte une tentative si le maximum n'est pas atteint.
     *
     * @return int 0 si la tentative est permise, sinon le nombre de secondes à attendre
     */
    public function compter(string $cle, int $maximum, int $dureeSecondes, int $maintenant): int;

    public function effacer(string $cle): void;
}
