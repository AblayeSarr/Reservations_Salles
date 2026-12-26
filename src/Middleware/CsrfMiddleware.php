<?php

namespace App\Middleware;

use App\Exception\AccesRefuseException;
use App\Security\Csrf;

class CsrfMiddleware implements MiddlewareInterface
{
    public function __construct(
        private Csrf $csrf
    ) {
    }

    public function verifier(string $methodeHttp, array $handler): void
    {
        if (in_array($methodeHttp, ['GET', 'HEAD'], true)) {
            return;
        }

        if (!$this->csrf->estValide($_POST[Csrf::CHAMP] ?? null)) {
            throw new AccesRefuseException(
                'Le formulaire a expiré ou n\'est pas valide. Rechargez la page puis réessayez.'
            );
        }
    }
}
