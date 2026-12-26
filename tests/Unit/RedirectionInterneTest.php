<?php

namespace Tests\Unit;

use App\Security\RedirectionInterne;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RedirectionInterneTest extends TestCase
{
    /** @return array<string, array{string, string}> */
    public static function adresses(): array
    {
        return [
            'page interne' => ['/reservations/create', '/reservations/create'],
            'page interne avec filtre' => ['/reservations?salle_id=2&page=3', '/reservations?salle_id=2&page=3'],
            'accueil' => ['/', '/'],
            'site externe sans protocole' => ['//evil.example/reservations/create', '/reservations/create'],
            'site externe avec protocole' => ['https://evil.example/admin', '/admin'],
            'double barre après le domaine' => ['https://evil.example//evil.example', '/defaut'],
            'triple barre' => ['///evil.example', '/defaut'],
            'barre inversée' => ['/\\evil.example', '/defaut'],
            'script' => ['javascript:alert(1)', '/defaut'],
            'vide' => ['', '/defaut'],
        ];
    }

    #[DataProvider('adresses')]
    public function test_la_redirection_reste_sur_le_site(string $url, string $attendu): void
    {
        $this->assertSame($attendu, RedirectionInterne::nettoyer($url, '/defaut'));
    }
}
