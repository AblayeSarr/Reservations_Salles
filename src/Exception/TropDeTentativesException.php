<?php

namespace App\Exception;

class TropDeTentativesException extends \RuntimeException
{
    public function __construct(public readonly int $secondes)
    {
        $minutes = (int) ceil($secondes / 60);

        parent::__construct(
            "Trop de tentatives de connexion. Réessayez dans {$minutes} minute" . ($minutes > 1 ? 's.' : '.')
        );
    }
}
