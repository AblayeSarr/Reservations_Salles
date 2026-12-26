<?php

namespace Tests\Integration;

use App\Repository\TentativeConnexionRepository;
use Illuminate\Database\Capsule\Manager as Capsule;
use PHPUnit\Framework\TestCase;

class TentativeConnexionIntegrationTest extends TestCase
{
    private TentativeConnexionRepository $repository;

    protected function setUp(): void
    {
        $racine = dirname(__DIR__, 2);
        $capsule = require $racine . '/config/database.php';

        (require $racine . '/database/migrations/007_create_tentatives_connexion_table.php')->up($capsule);

        $this->repository = new TentativeConnexionRepository();
    }

    public function test_le_blocage_prend_fin_apres_le_delai(): void
    {
        $this->assertSame(0, $this->repository->compter('a', 2, 900, 1000));
        $this->assertSame(0, $this->repository->compter('a', 2, 900, 1100));

        // Un essai bloqué ne prolonge pas l'attente.
        $this->assertSame(700, $this->repository->compter('a', 2, 900, 1200));
        $this->assertSame(1, $this->repository->compter('a', 2, 900, 1899));

        $this->assertSame(0, $this->repository->compter('a', 2, 900, 1900));
    }

    public function test_effacer_ne_concerne_qu_une_cle(): void
    {
        $this->repository->compter('a', 1, 900, 1000);
        $this->repository->compter('b', 1, 900, 1000);
        $this->repository->effacer('a');

        $this->assertSame(0, $this->repository->compter('a', 1, 900, 1000));
        $this->assertSame(900, $this->repository->compter('b', 1, 900, 1000));
    }

    public function test_les_lignes_expirees_sont_purgees(): void
    {
        $this->repository->compter('a', 5, 900, 1000);
        $this->repository->compter('b', 5, 900, 5000);

        $this->assertSame(['b'], Capsule::table('tentatives_connexion')->pluck('cle')->all());
    }
}
