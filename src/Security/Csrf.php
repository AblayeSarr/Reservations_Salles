<?php

namespace App\Security;

/** Jeton secret propre à la session, à joindre à chaque formulaire POST. */
class Csrf
{
    public const CHAMP = '_csrf';

    private const CLE = 'csrf';

    public function jeton(): string
    {
        return $_SESSION[self::CLE] ??= bin2hex(random_bytes(32));
    }

    public function estValide(mixed $jeton): bool
    {
        return is_string($jeton)
            && isset($_SESSION[self::CLE])
            && hash_equals($_SESSION[self::CLE], $jeton);
    }

    public function renouveler(): void
    {
        unset($_SESSION[self::CLE]);
    }
}
