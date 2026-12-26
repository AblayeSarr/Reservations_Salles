<?php

namespace App\Validation;

use Respect\Validation\Validatable;
use Respect\Validation\Validator as v;

class ReservationValidator implements ValidatorInterface
{
    /** Le premier format est celui des champs HTML datetime-local. */
    private const FORMATS_DATE = [
        'Y-m-d\TH:i',
        'Y-m-d\TH:i:s',
        'Y-m-d H:i',
        'Y-m-d H:i:s',
    ];

    private const MESSAGES = [
        'salle_id' => 'Veuillez choisir une salle valide.',
        'responsable' => 'Le nom du responsable doit contenir entre 2 et 120 caractères.',
        'email' => 'L\'adresse électronique est invalide.',
        'motif' => 'Le motif doit contenir entre 5 et 255 caractères.',
        'date_debut' => 'La date de début est invalide.',
        'date_fin' => 'La date de fin est invalide.',
    ];

    /** @var array<string, Validatable> */
    private array $validators;

    public function __construct()
    {
        $this->validators = [
            'salle_id' => v::intVal()->positive(),
            'responsable' => v::stringType()->length(2, 120),
            'email' => v::stringType()->email()->length(null, 255),
            'motif' => v::stringType()->length(5, 255),
            'date_debut' => $this->dateValidator(),
            'date_fin' => $this->dateValidator(),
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

        if (isset($acceptedData['salle_id'])) {
            $acceptedData['salle_id'] = (int) $acceptedData['salle_id'];
        }

        return new ValidationResult(
            $errors === [],
            $errors,
            $acceptedData
        );
    }

    private function dateValidator(): Validatable
    {
        return v::stringType()->anyOf(
            ...array_map(
                static fn (string $format): Validatable => v::dateTime($format),
                self::FORMATS_DATE
            )
        );
    }
}
