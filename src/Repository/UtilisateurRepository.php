<?php

namespace App\Repository;

use App\DTO\PageResultat;
use App\Model\Utilisateur;

class UtilisateurRepository implements UtilisateurRepositoryInterface
{
    public function findById(int $id): ?Utilisateur
    {
        return Utilisateur::find($id);
    }

    public function findByEmail(string $email): ?Utilisateur
    {
        return Utilisateur::query()->where('email', $email)->first();
    }

    public function findAll(): array
    {
        return Utilisateur::query()->orderBy('nom')->get()->all();
    }

    public function paginate(int $page, int $parPage): PageResultat
    {
        $query = Utilisateur::query()->orderByDesc('created_at')->orderByDesc('id');

        $total = $query->count();
        $page = PageResultat::borner($page, $total, $parPage);

        return new PageResultat(
            $query->forPage($page, $parPage)->get()->all(),
            $total,
            $page,
            $parPage
        );
    }

    public function save(Utilisateur $utilisateur): Utilisateur
    {
        $utilisateur->save();

        return $utilisateur;
    }

    public function countAdministrateursActifs(): int
    {
        return Utilisateur::query()
            ->where('role', Utilisateur::ROLE_ADMINISTRATEUR)
            ->where('actif', true)
            ->count();
    }
}
