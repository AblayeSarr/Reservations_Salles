<?php

namespace App\Middleware;

use App\Exception\AccesRefuseException;
use App\Exception\AuthentificationRequiseException;
use App\Model\Utilisateur;
use App\Security\Authentification;

class AccesMiddleware implements MiddlewareInterface
{
    public const PUBLIC = 'public';

    /** @param array<class-string, array<string, string>> $regles voir config/acces.php */
    public function __construct(
        private Authentification $authentification,
        private array $regles
    ) {
    }

    public function verifier(string $methodeHttp, array $handler): void
    {
        [$controleur, $action] = $handler;

        // Une action oubliée dans la configuration est réservée aux administrateurs.
        $niveau = $this->regles[$controleur][$action]
            ?? Utilisateur::ROLE_ADMINISTRATEUR;

        if ($niveau === self::PUBLIC) {
            return;
        }

        $utilisateur = $this->authentification->utilisateur();

        if ($utilisateur === null) {
            throw new AuthentificationRequiseException(
                'Connectez-vous pour accéder à cette page.'
            );
        }

        if (
            $niveau === Utilisateur::ROLE_ADMINISTRATEUR
            && !$utilisateur->estAdministrateur()
        ) {
            throw new AccesRefuseException(
                'Cette action est réservée aux administrateurs.'
            );
        }
    }
}
