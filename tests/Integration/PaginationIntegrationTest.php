<?php

namespace Tests\Integration;

use App\Model\Reservation;
use App\Model\Salle;
use App\Repository\ReservationRepository;
use PHPUnit\Framework\TestCase;

class PaginationIntegrationTest extends TestCase
{
    protected function setUp(): void
    {
        $racine = dirname(__DIR__, 2);
        $capsule = require $racine . '/config/database.php';

        (require $racine . '/database/migrations/001_create_salles_table.php')->up($capsule);
        (require $racine . '/database/migrations/002_create_reservations_table.php')->up($capsule);

        foreach (['A' => 12, 'B' => 3] as $nom => $nombre) {
            $salle = Salle::create([
                'nom' => $nom,
                'batiment' => 'Bâtiment Test',
                'capacite' => 30,
                'type' => 'cours',
                'active' => true,
            ]);

            for ($jour = 1; $jour <= $nombre; $jour++) {
                Reservation::create([
                    'salle_id' => $salle->id,
                    'responsable' => 'Awa Ndiaye',
                    'email' => 'awa.ndiaye@universite.sn',
                    'motif' => 'Test pagination',
                    'date_debut' => sprintf('2030-09-%02d 10:00:00', $jour),
                    'date_fin' => sprintf('2030-09-%02d 12:00:00', $jour),
                    'statut' => 'confirmée',
                ]);
            }
        }
    }

    public function test_les_pages_couvrent_tout_sans_doublon(): void
    {
        $repository = new ReservationRepository();

        $premiere = $repository->paginate(1, 10);
        $seconde = $repository->paginate(2, 10);

        $this->assertSame(15, $premiere->total);
        $this->assertSame(2, $premiere->nombrePages);
        $this->assertCount(10, $premiere->elements);

        $ids = array_map(
            static fn ($reservation) => $reservation->id,
            [...$premiere->elements, ...$seconde->elements]
        );

        $this->assertCount(15, array_unique($ids));
    }

    public function test_pagination_filtree_et_page_hors_limites(): void
    {
        $repository = new ReservationRepository();

        $this->assertSame(3, $repository->paginate(1, 10, 2)->total);

        $derniere = $repository->paginate(999, 10, 1);

        $this->assertSame(2, $derniere->page);
        $this->assertCount(2, $derniere->elements);
        $this->assertSame(1, $repository->paginate(-5, 10)->page);
    }
}
