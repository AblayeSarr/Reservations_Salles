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
    private const DUREE_MAX_HEURES = 4;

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

        $finMaximale = $dto->getDateDebut()->modify(
            '+' . self::DUREE_MAX_HEURES . ' hours'
        );

        if ($dto->getDateFin() > $finMaximale) {
            throw new \InvalidArgumentException(
                'Une réservation ne peut pas dépasser quatre heures.'
            );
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
