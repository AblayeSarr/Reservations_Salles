<?php

namespace App\Repository;

use App\DTO\PageResultat;
use App\Model\Reservation;

class ReservationRepository implements ReservationRepositoryInterface
{
    public function findAll(): array
    {
        return Reservation::with('salle')->get()->all();
    }

    public function paginate(int $page, int $parPage, ?int $salleId = null, ?int $utilisateurId = null, ?string $email = null): PageResultat
    {
        $query = Reservation::query()
            ->with('salle')
            ->orderByDesc('date_debut')
            ->orderByDesc('id');

        if ($salleId !== null) {
            $query->where('salle_id', $salleId);
        }

        if ($utilisateurId !== null) {
            $query->where(function ($q) use ($utilisateurId, $email): void {
                $q->where('utilisateur_id', $utilisateurId);
                if ($email !== null && $email !== '') {
                    $q->orWhere(function ($q2) use ($email): void {
                        $q2->whereNull('utilisateur_id')->where('email', $email);
                    });
                }
            });
        }

        $total = $query->count();
        $page = PageResultat::borner($page, $total, $parPage);

        return new PageResultat(
            $query->forPage($page, $parPage)->get()->all(),
            $total,
            $page,
            $parPage
        );
    }

    public function findUpcomingBySalle(int $salleId, \DateTimeInterface $depuis): array
    {
        return Reservation::query()
            ->where('salle_id', $salleId)
            ->where('statut', Reservation::STATUT_CONFIRMEE)
            ->where('date_fin', '>', $depuis)
            ->orderBy('date_debut')
            ->get()
            ->all();
    }

    public function findById(int $id): ?Reservation
    {
        return Reservation::with('salle')->find($id);
    }

    public function findOverlapping(
        int $salleId,
        \DateTimeInterface $dateDebut,
        \DateTimeInterface $dateFin
    ): ?Reservation {
        return Reservation::query()
            ->where('salle_id', $salleId)
            ->where('statut', Reservation::STATUT_CONFIRMEE)
            ->where('date_debut', '<', $dateFin)
            ->where('date_fin', '>', $dateDebut)
            ->first();
    }

    public function save(Reservation $reservation): Reservation
    {
        $reservation->save();

        return $reservation;
    }

    public function cancel(Reservation $reservation): Reservation
    {
        $reservation->statut = Reservation::STATUT_ANNULEE;
        $reservation->save();

        return $reservation;
    }
}