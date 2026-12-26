<?php

namespace App\Validation;

use App\Model\Salle;
use Respect\Validation\Validatable;
use Respect\Validation\Validator as v;

class SalleValidator implements ValidatorInterface
{
    private const MESSAGES = [
        'nom' => 'Le nom doit contenir entre 2 et 100 caractères.',
        'batiment' => 'Le bâtiment doit contenir entre 2 et 100 caractères.',
        'capacite' => 'La capacité doit être un entier compris entre 1 et 1 000.',
        'type' => 'Le type de salle est invalide.',
        'active' => 'La valeur doit être un booléen.',
    ];

    /** @var array<string, Validatable> */
    private array $validators;

    public function __construct()
    {
        $this->validators = [
            'nom' => v::stringType()->length(2, 100),
            'batiment' => v::stringType()->length(2, 100),
            'capacite' => v::intVal()->between(1, 1000),
            'type' => v::in(Salle::TYPES, true),
            'active' => v::boolVal(),
        ];
    }

    public function validate(array $data): ValidationResult
    {
        $errors = [];
        $acceptedData = [];

        foreach ($this->validators as $field => $validator) {
            $value = $data[$field] ?? null;

            if (is_string($value)) {
                $value = trim($value);
            }

            if ($value === null || $value === '') {
                $errors[$field] = ['Ce champ est obligatoire.'];
            } elseif (!$validator->validate($value)) {
                $errors[$field] = [self::MESSAGES[$field]];
            } else {
                $acceptedData[$field] = $value;
            }
        }

        if (isset($acceptedData['capacite'])) {
            $acceptedData['capacite'] = (int) $acceptedData['capacite'];
        }

        if (isset($acceptedData['active'])) {
            $acceptedData['active'] = filter_var(
                $acceptedData['active'],
                FILTER_VALIDATE_BOOL
            );
        }

        return new ValidationResult(
            $errors === [],
            $errors,
            $acceptedData
        );
    }
}
