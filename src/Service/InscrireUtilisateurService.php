<?php

namespace App\Service;

use App\Model\Utilisateur;
use App\Repository\UtilisateurRepositoryInterface;

class InscrireUtilisateurService
{
    public function __construct(
        private UtilisateurRepositoryInterface $utilisateurRepository
    ) {
    }

    /** @throws \InvalidArgumentException si l'email est déjà utilisé */
    public function inscrire(string $nom, string $email, string $motDePasse): Utilisateur
    {
        if ($this->utilisateurRepository->findByEmail($email) !== null) {
            throw new \InvalidArgumentException(
                'Un compte existe déjà avec cette adresse électronique.'
            );
        }

        $utilisateur = new Utilisateur([
            'nom' => $nom,
            'email' => $email,
        ]);
        $utilisateur->mot_de_passe = password_hash($motDePasse, PASSWORD_DEFAULT);
        $utilisateur->role = Utilisateur::ROLE_RESPONSABLE;

        return $this->utilisateurRepository->save($utilisateur);
    }
}
