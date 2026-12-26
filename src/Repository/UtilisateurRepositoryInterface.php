<?php

namespace App\Repository;

use App\DTO\PageResultat;
use App\Model\Utilisateur;

interface UtilisateurRepositoryInterface
{
    public function findById(int $id): ?Utilisateur;

    public function findByEmail(string $email): ?Utilisateur;

    /** @return Utilisateur[] */
    public function findAll(): array;

    public function paginate(int $page, int $parPage): PageResultat;

    public function save(Utilisateur $utilisateur): Utilisateur;

    public function countAdministrateursActifs(): int;
}
