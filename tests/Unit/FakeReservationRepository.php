<?php

namespace Tests\Unit;

use App\DTO\PageResultat;
use App\Model\Reservation;
use App\Repository\ReservationRepositoryInterface;

class FakeReservationRepository implements ReservationRepositoryInterface
{
    /** @var list<string> appels liés à la création, dans l'ordre */
    public array $journal = [];

    public function findAll(): array
    {
        return [];
    }

    public function paginate(int $page, int $parPage, ?int $salleId = null, ?int $utilisateurId = null, ?string $email = null): PageResultat
    {
        return new PageResultat([], 0, $page, $parPage);
    }

    public function findUpcomingBySalle(int $salleId, \DateTimeInterface $depuis): array
    {
        return [];
    }

    public function findById(int $id): ?Reservation
    {
        return null;
    }

    public function avecSalleVerrouillee(int $salleId, \Closure $operation): mixed
    {
        $this->journal[] = 'verrou';
        $resultat = $operation();
        $this->journal[] = 'fin';

        return $resultat;
    }

    public function findOverlapping(
        int $salleId,
        \DateTimeInterface $dateDebut,
        \DateTimeInterface $dateFin
    ): ?Reservation {
        $this->journal[] = 'verification';

        if (
            $salleId === 2
            && $dateDebut < new \DateTimeImmutable('2030-09-10 12:00:00')
            && $dateFin > new \DateTimeImmutable('2030-09-10 10:00:00')
        ) {
            return new class extends Reservation {
                public $salle_id = 2;
                public $statut = 'confirmée';
            };
        }

        return null;
    }

    public function save(Reservation $reservation): Reservation
    {
        $this->journal[] = 'enregistrement';

        return $reservation;
    }

    public function cancel(Reservation $reservation): Reservation
    {
        return $reservation;
    }
}
