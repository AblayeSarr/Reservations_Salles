<?php

namespace App\Security;

use App\Model\Utilisateur;
use App\Repository\UtilisateurRepositoryInterface;

/** État de connexion conservé en session. */
class Authentification
{
    private const CLE = 'utilisateur';

    public function __construct(
        private UtilisateurRepositoryInterface $utilisateurRepository,
        private Csrf $csrf
    ) {
    }

    public function connecter(Utilisateur $utilisateur): void
    {
        $this->regenererSession();

        $_SESSION[self::CLE] = [
            'id' => (int) $utilisateur->id,
            'nom' => $utilisateur->nom,
            'email' => $utilisateur->email,
            'admin' => $utilisateur->estAdministrateur(),
            'role' => $utilisateur->role,
        ];
    }

    public function deconnecter(): void
    {
        unset($_SESSION[self::CLE]);

        $this->regenererSession();
    }

    /**
     * Relu en base : un compte supprimé ou un rôle modifié prend effet
     * immédiatement. À utiliser pour toute décision d'accès.
     */
    public function utilisateur(): ?Utilisateur
    {
        $id = $_SESSION[self::CLE]['id'] ?? null;
        if ($id === null) {
            return null;
        }

        $utilisateur = $this->utilisateurRepository->findById($id);

        if ($utilisateur === null || !$utilisateur->estActif()) {
            $this->deconnecter();
            return null;
        }

        return $utilisateur;
    }

    /**
     * Copie en session, pour l'affichage uniquement : ne nécessite pas la base,
     * ce qui permet d'afficher la page d'erreur même si elle est indisponible.
     *
     * @return array{id: int, nom: string, email: string, admin: bool}|null
     */
    public function profil(): ?array
    {
        return $_SESSION[self::CLE] ?? null;
    }

    /** Nouvel identifiant de session, contre la fixation de session. */
    private function regenererSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        $this->csrf->renouveler();
    }
}
