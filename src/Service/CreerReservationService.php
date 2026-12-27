<?php

namespace App\Service;

use App\DTO\CreerReservationDTO;
use App\Exception\SalleIndisponibleException;
use App\Factory\ReservationFactoryInterface;
use App\Model\Reservation;
use App\Repository\ReservationRepositoryInterface;
use App\Repository\SalleRepositoryInterface;

class CreerReservationService
{
    public const DUREE_MAX_HEURES = 4;
    public const DUREE_MIN_MINUTES = 30;

    /** Heures d'ouverture des salles, tous les jours. */
    public const HEURE_OUVERTURE = 8;
    public const HEURE_FERMETURE = 20;

    public function __construct(
        private SalleRepositoryInterface $salleRepository,
        private ReservationRepositoryInterface $reservationRepository,
        private ReservationFactoryInterface $reservationFactory
    ) {
    }

    public function creer(CreerReservationDTO $dto): Reservation
    {
        $salle = $this->salleRepository->findById($dto->getSalleId());

        if ($salle === null) {
            throw new SalleIndisponibleException(
                'La salle demandée n’existe pas.'
            );
        }

        if (!$salle->active) {
            throw new SalleIndisponibleException(
                'Cette salle ne peut pas être réservée.'
            );
        }

        if ($dto->getDateDebut() >= $dto->getDateFin()) {
            throw new \InvalidArgumentException(
                'La date de début doit être avant la date de fin.'
            );
        }

        $finMinimale = $dto->getDateDebut()->modify(
            '+' . self::DUREE_MIN_MINUTES . ' minutes'
        );

        if ($dto->getDateFin() < $finMinimale) {
            throw new \InvalidArgumentException(
                'Une réservation doit durer au moins ' . self::DUREE_MIN_MINUTES . ' minutes.'
            );
        }

        $finMaximale = $dto->getDateDebut()->modify(
            '+' . self::DUREE_MAX_HEURES . ' hours'
        );

        if ($dto->getDateFin() > $finMaximale) {
            throw new \InvalidArgumentException(
                'Une réservation ne peut pas dépasser quatre heures.'
            );
        }

        // Bornes prises le jour du début : un créneau qui passe minuit est refusé.
        $ouverture = $dto->getDateDebut()->setTime(self::HEURE_OUVERTURE, 0);
        $fermeture = $dto->getDateDebut()->setTime(self::HEURE_FERMETURE, 0);

        if ($dto->getDateDebut() < $ouverture || $dto->getDateFin() > $fermeture) {
            throw new \InvalidArgumentException(sprintf(
                'Les salles sont ouvertes de %d h à %d h. Choisissez un créneau dans ces horaires.',
                self::HEURE_OUVERTURE,
                self::HEURE_FERMETURE
            ));
        }

        $maintenant = new \DateTimeImmutable();

        if ($dto->getDateDebut() <= $maintenant) {
            throw new \InvalidArgumentException(
                'La réservation doit commencer dans le futur.'
            );
        }

        return $this->reservationRepository->avecSalleVerrouillee(
            $dto->getSalleId(),
            function () use ($dto): Reservation {
                $reservationExistante = $this->reservationRepository->findOverlapping(
                    $dto->getSalleId(),
                    $dto->getDateDebut(),
                    $dto->getDateFin()
                );

                if ($reservationExistante !== null) {
                    throw new SalleIndisponibleException(
                        'La salle est indisponible pendant cette période.'
                    );
                }

                return $this->reservationRepository->save(
                    $this->reservationFactory->create($dto)
                );
            }
        );
    }
}
