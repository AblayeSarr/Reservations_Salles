<?php

namespace App\Middleware;

use App\Exception\AccesRefuseException;
use App\Exception\FormulaireExpireException;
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

        // Au-delà de post_max_size, PHP vide $_POST : le jeton semblerait expiré.
        $limite = ini_parse_quantity((string) ini_get('post_max_size'));
        if ($_POST === [] && $limite > 0 && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $limite) {
            throw new AccesRefuseException(
                'Les fichiers envoyés sont trop lourds au total. Envoyez moins de photos à la fois.'
            );
        }

        if (!$this->csrf->estValide($_POST[Csrf::CHAMP] ?? null)) {
            throw new FormulaireExpireException(
                'Le formulaire avait expiré. Il vient d\'être renouvelé : réessayez.'
            );
        }
    }
}
