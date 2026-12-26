<?php

namespace App\Controller;

use App\Model\Utilisateur;
use App\Repository\UtilisateurRepositoryInterface;
use App\Response\ResponseStrategyInterface;
use App\Security\Authentification;

class UtilisateurController
{
    private const PAR_PAGE = 10;

    public function __construct(
        private UtilisateurRepositoryInterface $utilisateurRepository,
        private Authentification $authentification,
        private ResponseStrategyInterface $responseStrategy
    ) {
    }

    public function index(): void
    {
        $page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;

        $this->render('utilisateur/index', [
            'pagination' => $this->utilisateurRepository->paginate($page, self::PAR_PAGE),
        ]);
    }

    public function toggleRole(int $id): void
    {
        $utilisateur = $this->utilisateurRepository->findById($id);

        if ($utilisateur === null) {
            $this->notFound();
            return;
        }

        $acteur = $this->authentification->utilisateur();
        if ($acteur !== null && (int) $acteur->id === (int) $utilisateur->id) {
            $_SESSION['error'] = 'Vous ne pouvez pas modifier votre propre rôle.';
            $this->redirect();
        }

        $nouveauRole = $utilisateur->estAdministrateur()
            ? Utilisateur::ROLE_RESPONSABLE
            : Utilisateur::ROLE_ADMINISTRATEUR;

        if ($nouveauRole === Utilisateur::ROLE_RESPONSABLE && $this->utilisateurRepository->countAdministrateursActifs() <= 1 && $utilisateur->estAdministrateur()) {
            $_SESSION['error'] = 'Impossible de rétrograder le dernier administrateur actif.';
            $this->redirect();
        }

        $utilisateur->role = $nouveauRole;
        $this->utilisateurRepository->save($utilisateur);

        $_SESSION['success'] = $nouveauRole === Utilisateur::ROLE_ADMINISTRATEUR
            ? 'Le compte est maintenant administrateur.'
            : 'Le compte est maintenant responsable.';

        $this->redirect();
    }

    public function toggleActif(int $id): void
    {
        $utilisateur = $this->utilisateurRepository->findById($id);

        if ($utilisateur === null) {
            $this->notFound();
            return;
        }

        $acteur = $this->authentification->utilisateur();
        if ($acteur !== null && (int) $acteur->id === (int) $utilisateur->id) {
            $_SESSION['error'] = 'Vous ne pouvez pas désactiver votre propre compte.';
            $this->redirect();
        }

        $vaDesactiver = $utilisateur->estActif();
        if ($vaDesactiver && $utilisateur->estAdministrateur() && $this->utilisateurRepository->countAdministrateursActifs() <= 1) {
            $_SESSION['error'] = 'Impossible de désactiver le dernier administrateur actif.';
            $this->redirect();
        }

        $utilisateur->actif = !$utilisateur->estActif();
        $this->utilisateurRepository->save($utilisateur);

        $_SESSION['success'] = $utilisateur->estActif()
            ? 'Le compte a été réactivé.'
            : 'Le compte a été désactivé.';

        $this->redirect();
    }

    private function redirect(): void
    {
        header('Location: /utilisateurs');
        exit;
    }

    private function notFound(): void
    {
        http_response_code(404);
        echo $this->responseStrategy->render('error/404', [
            'message' => 'Utilisateur introuvable.',
        ]);
    }

    private function render(string $view, array $data = []): void
    {
        echo $this->responseStrategy->render($view, $data);
    }
}
