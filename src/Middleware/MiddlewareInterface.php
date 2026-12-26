<?php

namespace App\Middleware;

interface MiddlewareInterface
{
    /**
     * Contrôle exécuté avant l'action. Lève une exception pour l'interrompre.
     *
     * @param array{0: class-string, 1: string} $handler
     */
    public function verifier(string $methodeHttp, array $handler): void;
}
