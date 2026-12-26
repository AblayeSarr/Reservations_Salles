<?php

namespace App\Validation;

use Respect\Validation\Validator as v;

class ConnexionValidator implements ValidatorInterface
{
    public function validate(array $data): ValidationResult
    {
        $errors = [];

        $email = is_string($data['email'] ?? null) ? trim($data['email']) : '';
        $motDePasse = $data['mot_de_passe'] ?? null;

        if (!v::email()->validate($email)) {
            $errors['email'] = ['L\'adresse électronique est invalide.'];
        }

        if (!v::stringType()->notEmpty()->validate($motDePasse)) {
            $errors['mot_de_passe'] = ['Ce champ est obligatoire.'];
        }

        return new ValidationResult(
            $errors === [],
            $errors,
            $errors === [] ? ['email' => $email, 'mot_de_passe' => $motDePasse] : []
        );
    }
}
