<?php

namespace App\DTO;

class CreerReservationDTO
{
    public function __construct(
        private int $salleId,
        private string $responsable,
        private string $email,
        private string $motif,
        private \DateTimeImmutable $dateDebut,
        private \DateTimeImmutable $dateFin,
        private ?int $utilisateurId = null
    ) {
    }

    public function getSalleId(): int
    {
        return $this->salleId;
    }

    public function getUtilisateurId(): ?int
    {
        return $this->utilisateurId;
    }

    public function getResponsable(): string
    {
        return $this->responsable;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getMotif(): string
    {
        return $this->motif;
    }

    public function getDateDebut(): \DateTimeImmutable
    {
        return $this->dateDebut;
    }

    public function getDateFin(): \DateTimeImmutable
    {
        return $this->dateFin;
    }

    public static function builder(): CreerReservationDTOBuilder
    {
        return new CreerReservationDTOBuilder();
    }
}
