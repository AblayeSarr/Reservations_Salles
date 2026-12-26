<?php

namespace Tests\Unit;

use App\DTO\PageResultat;
use App\Model\Utilisateur;
use App\Repository\UtilisateurRepositoryInterface;

/** Comptes : 1 administrateur, 2 responsable. Mot de passe : « motdepasse ». */
class FakeUtilisateurRepository implements UtilisateurRepositoryInterface
{
    public function findById(int $id): ?Utilisateur
    {
        if (!in_array($id, [1, 2], true)) {
            return null;
        }

        $utilisateur = new Utilisateur();
        $utilisateur->id = $id;
        $utilisateur->nom = 'Compte ' . $id;
        $utilisateur->email = "compte{$id}@universite.sn";
        $utilisateur->mot_de_passe = password_hash('motdepasse', PASSWORD_BCRYPT, ['cost' => 4]);
        $utilisateur->role = $id === 1
            ? Utilisateur::ROLE_ADMINISTRATEUR
            : Utilisateur::ROLE_RESPONSABLE;
        $utilisateur->actif = true;

        return $utilisateur;
    }

    public function findByEmail(string $email): ?Utilisateur
    {
        return match ($email) {
            'compte1@universite.sn' => $this->findById(1),
            'compte2@universite.sn' => $this->findById(2),
            default => null,
        };
    }

    public function findAll(): array
    {
        return array_values(array_filter([$this->findById(1), $this->findById(2)]));
    }

    public function paginate(int $page, int $parPage): PageResultat
    {
        $all = $this->findAll();
        return new PageResultat($all, count($all), $page, $parPage);
    }

    public function save(Utilisateur $utilisateur): Utilisateur
    {
        return $utilisateur;
    }

    public function countAdministrateursActifs(): int
    {
        return 1;
    }
}
