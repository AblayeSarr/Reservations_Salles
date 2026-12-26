<?php

namespace App\Controller;

use App\Exception\TropDeTentativesException;
use App\Response\ResponseStrategyInterface;
use App\Security\Authentification;
use App\Security\RedirectionInterne;
use App\Service\AuthentifierUtilisateurService;
use App\Validation\ConnexionValidator;

class ConnexionController
{
    public function __construct(
        private ConnexionValidator $connexionValidator,
        private AuthentifierUtilisateurService $authentifierUtilisateurService,
        private Authentification $authentification,
        private ResponseStrategyInterface $responseStrategy
    ) {
    }

    public function create(): void
    {
        $profil = $this->authentification->profil();
        if ($profil !== null) {
            header('Location: ' . (!empty($profil['admin']) ? '/admin' : '/'));
            exit;
        }

        $this->renderForm();
    }

    public function store(): void
    {
        $result = $this->connexionValidator->validate($_POST);

        if (!$result->isValid()) {
            http_response_code(422);

            $this->renderForm($_POST['email'] ?? '', $result->errors());

            return;
        }

        $data = $result->data();

        try {
            $utilisateur = $this->authentifierUtilisateurService->authentifier(
                $data['email'],
                $data['mot_de_passe']
            );
        } catch (TropDeTentativesException $exception) {
            http_response_code(429);
            header('Retry-After: ' . $exception->secondes);

            $this->renderForm($data['email'], [], $exception->getMessage());

            return;
        }

        if ($utilisateur === null) {
            http_response_code(422);

            $this->renderForm(
                $data['email'],
                [],
                'Adresse électronique ou mot de passe incorrect.'
            );

            return;
        }

        $this->authentification->connecter($utilisateur);

        $accueil = $utilisateur->estAdministrateur() ? '/admin' : '/';
        $destination = RedirectionInterne::nettoyer($_SESSION['apres_connexion'] ?? $accueil, $accueil);
        unset($_SESSION['apres_connexion']);

        // L'admin arrive toujours sur son espace de gestion.
        if ($utilisateur->estAdministrateur() && str_starts_with($destination, '/reservations/create')) {
            $destination = '/admin';
        }

        $_SESSION['success'] = 'Vous êtes connecté.';

        header('Location: ' . $destination);

        exit;
    }

    public function destroy(): void
    {
        $this->authentification->deconnecter();

        $_SESSION['success'] = 'Vous êtes déconnecté.';

        header('Location: /');

        exit;
    }

    private function renderForm(
        mixed $email = '',
        array $errors = [],
        ?string $globalError = null
    ): void {
        echo $this->responseStrategy->render('auth/connexion', [
            'email' => is_string($email) ? $email : '',
            'errors' => $errors,
            'globalError' => $globalError,
        ]);
    }
}
