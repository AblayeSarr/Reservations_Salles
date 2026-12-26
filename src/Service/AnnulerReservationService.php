<?php

namespace App\Service;

use App\Exception\AccesRefuseException;
use App\Exception\ReservationIntrouvableException;
use App\Model\Reservation;
use App\Model\Utilisateur;
use App\Repository\ReservationRepositoryInterface;

class AnnulerReservationService
{
    public function __construct(
        private ReservationRepositoryInterface $reservationRepository
    ) {
    }

    public function annuler(int $id, ?Utilisateur $acteur = null): Reservation
    {
        $reservation = $this->reservationRepository->findById($id);

        if ($reservation === null) {
            throw new ReservationIntrouvableException(
                'La réservation demandée est introuvable.'
            );
        }

        if ($reservation->statut === Reservation::STATUT_ANNULEE) {
            return $reservation;
        }

        if ($acteur !== null && !$reservation->estGerablePar($acteur)) {
            throw new AccesRefuseException(
                'Vous ne pouvez annuler que vos propres réservations.'
            );
        }

        return $this->reservationRepository->cancel($reservation);
    }
}
