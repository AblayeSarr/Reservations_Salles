<?php

namespace App\Validation;

use Respect\Validation\Validator as v;

class InscriptionValidator implements ValidatorInterface
{
    public function validate(array $data): ValidationResult
    {
        $errors = [];

        $nom = is_string($data['nom'] ?? null) ? trim($data['nom']) : '';
        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
        $motDePasse = $data['mot_de_passe'] ?? '';
        $confirmation = $data['mot_de_passe_confirmation'] ?? '';

        if (!v::stringType()->length(2, 120)->validate($nom)) {
            $errors['nom'] = ['Le nom doit contenir entre 2 et 120 caractères.'];
        }

        if (!v::email()->length(null, 255)->validate($email)) {
            $errors['email'] = ['L\'adresse électronique est invalide.'];
        }

        if (!v::stringType()->length(8, 72)->validate($motDePasse)) {
            $errors['mot_de_passe'] = ['Le mot de passe doit contenir au moins 8 caractères.'];
        }

        if (!is_string($confirmation) || $confirmation !== $motDePasse) {
            $errors['mot_de_passe_confirmation'] = ['La confirmation ne correspond pas au mot de passe.'];
        }

        return new ValidationResult(
            $errors === [],
            $errors,
            $errors === [] ? [
                'nom' => $nom,
                'email' => $email,
                'mot_de_passe' => $motDePasse,
            ] : []
        );
    }
}
