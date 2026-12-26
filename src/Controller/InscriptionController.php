<?php

namespace App\Controller;

use App\Response\ResponseStrategyInterface;
use App\Security\Authentification;
use App\Service\InscrireUtilisateurService;
use App\Validation\InscriptionValidator;

class InscriptionController
{
    public function __construct(
        private InscriptionValidator $inscriptionValidator,
        private InscrireUtilisateurService $inscrireUtilisateurService,
        private Authentification $authentification,
        private ResponseStrategyInterface $responseStrategy
    ) {
    }

    public function create(): void
    {
        if ($this->authentification->profil() !== null) {
            header('Location: /');
            exit;
        }

        $this->renderForm();
    }

    public function store(): void
    {
        if ($this->authentification->profil() !== null) {
            header('Location: /');
            exit;
        }

        $result = $this->inscriptionValidator->validate($_POST);

        if (!$result->isValid()) {
            http_response_code(422);
            $this->renderForm($_POST, $result->errors());
            return;
        }

        $data = $result->data();

        try {
            $utilisateur = $this->inscrireUtilisateurService->inscrire(
                $data['nom'],
                $data['email'],
                $data['mot_de_passe']
            );
        } catch (\InvalidArgumentException $exception) {
            http_response_code(422);
            $this->renderForm($_POST, [], $exception->getMessage());
            return;
        }

        $this->authentification->connecter($utilisateur);
        $_SESSION['success'] = 'Votre compte a été créé. Bienvenue !';
        header('Location: /');
        exit;
    }

    private function renderForm(array $data = [], array $errors = [], ?string $globalError = null): void
    {
        echo $this->responseStrategy->render('auth/inscription', [
            'data' => [
                'nom' => is_string($data['nom'] ?? null) ? $data['nom'] : '',
                'email' => is_string($data['email'] ?? null) ? $data['email'] : '',
            ],
            'errors' => $errors,
            'globalError' => $globalError,
        ]);
    }
}
