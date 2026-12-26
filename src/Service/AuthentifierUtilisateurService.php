<?php

namespace App\Service;

use App\Model\Utilisateur;
use App\Repository\UtilisateurRepositoryInterface;

class AuthentifierUtilisateurService
{
    public function __construct(
        private UtilisateurRepositoryInterface $utilisateurRepository
    ) {
    }

    /** Retourne null sans préciser si l'email ou le mot de passe est en cause. */
    public function authentifier(string $email, string $motDePasse): ?Utilisateur
    {
        $utilisateur = $this->utilisateurRepository->findByEmail($email);

        if ($utilisateur === null) {
            // Même coût que password_verify() : le temps de réponse ne révèle
            // pas si l'adresse existe.
            password_hash($motDePasse, PASSWORD_DEFAULT);

            return null;
        }

        if (!$utilisateur->estActif()) {
            return null;
        }

        return password_verify($motDePasse, $utilisateur->mot_de_passe)
            ? $utilisateur
            : null;
    }
}
