<?php

namespace App\Service;

use App\Exception\TropDeTentativesException;
use App\Model\Utilisateur;
use App\Repository\TentativeConnexionRepositoryInterface;
use App\Repository\UtilisateurRepositoryInterface;

class AuthentifierUtilisateurService
{
    public const TENTATIVES_MAX = 5;
    public const DUREE_SECONDES = 15 * 60;

    public function __construct(
        private UtilisateurRepositoryInterface $utilisateurRepository,
        private TentativeConnexionRepositoryInterface $tentativeRepository
    ) {
    }

    /**
     * Retourne null sans préciser si l'email ou le mot de passe est en cause.
     *
     * @throws TropDeTentativesException y compris pour une adresse inconnue,
     *         afin de ne pas révéler quels comptes existent
     */
    public function authentifier(string $email, string $motDePasse): ?Utilisateur
    {
        $utilisateur = $this->utilisateurRepository->findByEmail($email);

        // Adresse enregistrée de préférence : MySQL ignore la casse, une variante
        // de l'email ne doit pas donner droit à de nouveaux essais.
        $cle = hash('sha256', mb_strtolower($utilisateur->email ?? $email));

        // Compté avant la vérification, puis effacé en cas de succès.
        $attente = $this->tentativeRepository->compter(
            $cle,
            self::TENTATIVES_MAX,
            self::DUREE_SECONDES,
            time()
        );

        if ($attente > 0) {
            throw new TropDeTentativesException($attente);
        }

        if ($utilisateur === null) {
            // Même coût que password_verify() : le temps de réponse ne révèle
            // pas si l'adresse existe.
            password_hash($motDePasse, PASSWORD_DEFAULT);

            return null;
        }

        if (!$utilisateur->estActif() || !password_verify($motDePasse, $utilisateur->mot_de_passe)) {
            return null;
        }

        $this->tentativeRepository->effacer($cle);

        return $utilisateur;
    }
}
