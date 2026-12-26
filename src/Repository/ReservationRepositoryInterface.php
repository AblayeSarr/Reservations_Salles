<?php

namespace App\Repository;

use App\DTO\PageResultat;
use App\Model\Reservation;

interface ReservationRepositoryInterface
{
    /** @return Reservation[] */
    public function findAll(): array;

    /** Une page de réservations, éventuellement limitée à une salle et/ou un utilisateur. */
    public function paginate(int $page, int $parPage, ?int $salleId = null, ?int $utilisateurId = null, ?string $email = null): PageResultat;

    /** @return Reservation[] réservations confirmées non terminées à la date donnée */
    public function findUpcomingBySalle(int $salleId, \DateTimeInterface $depuis): array;

    public function findById(int $id): ?Reservation;

    /**
     * Exécute l'opération dans une transaction qui verrouille la salle : deux
     * réservations simultanées de la même salle sont traitées l'une après l'autre.
     * L'opération peut être relancée en cas d'interblocage.
     *
     * @template T
     * @param \Closure(): T $operation
     * @return T
     */
    public function avecSalleVerrouillee(int $salleId, \Closure $operation): mixed;

    public function findOverlapping(
        int $salleId,
        \DateTimeInterface $dateDebut,
        \DateTimeInterface $dateFin
    ): ?Reservation;

    public function save(Reservation $reservation): Reservation;

    public function cancel(Reservation $reservation): Reservation;
}
