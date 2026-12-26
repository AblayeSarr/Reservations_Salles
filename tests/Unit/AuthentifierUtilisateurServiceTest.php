<?php

namespace Tests\Unit;

use App\Exception\TropDeTentativesException;
use App\Service\AuthentifierUtilisateurService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class AuthentifierUtilisateurServiceTest extends TestCase
{
    private AuthentifierUtilisateurService $service;

    protected function setUp(): void
    {
        $this->service = new AuthentifierUtilisateurService(
            new FakeUtilisateurRepository(),
            new FakeTentativeConnexionRepository()
        );
    }

    /** @return array<string, array{string}> */
    public static function adresses(): array
    {
        return [
            'compte existant' => ['compte2@universite.sn'],
            'adresse inconnue' => ['inconnu@universite.sn'],
        ];
    }

    #[DataProvider('adresses')]
    public function test_le_sixieme_essai_est_bloque_meme_avec_le_bon_mot_de_passe(string $email): void
    {
        $this->echouer($email, 5);

        $this->expectException(TropDeTentativesException::class);
        $this->expectExceptionMessage('Réessayez dans 15 minutes.');

        $this->service->authentifier($email, 'motdepasse');
    }

    public function test_une_connexion_reussie_remet_le_compteur_a_zero(): void
    {
        $this->echouer('compte2@universite.sn', 4);
        $this->assertNotNull($this->service->authentifier('compte2@universite.sn', 'motdepasse'));

        $this->echouer('compte2@universite.sn', 4);
        $this->assertNotNull($this->service->authentifier('compte2@universite.sn', 'motdepasse'));
    }

    public function test_un_compte_bloque_ne_bloque_pas_les_autres(): void
    {
        $this->echouer('compte2@universite.sn', 5);

        $this->assertNotNull($this->service->authentifier('compte1@universite.sn', 'motdepasse'));
    }

    public function test_la_casse_de_l_adresse_ne_donne_pas_de_nouveaux_essais(): void
    {
        $this->echouer('inconnu@universite.sn', 5);

        $this->expectException(TropDeTentativesException::class);

        $this->service->authentifier('INCONNU@Universite.sn', 'mauvais');
    }

    private function echouer(string $email, int $fois): void
    {
        for ($i = 0; $i < $fois; $i++) {
            $this->assertNull($this->service->authentifier($email, 'mauvais'));
        }
    }
}
