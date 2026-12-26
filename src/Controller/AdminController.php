<?php

namespace App\Controller;

use App\Model\Reservation;
use App\Repository\ReservationRepositoryInterface;
use App\Repository\SalleRepositoryInterface;
use App\Repository\UtilisateurRepositoryInterface;
use App\Response\ResponseStrategyInterface;

class AdminController
{
    public function __construct(
        private SalleRepositoryInterface $salleRepository,
        private ReservationRepositoryInterface $reservationRepository,
        private UtilisateurRepositoryInterface $utilisateurRepository,
        private ResponseStrategyInterface $responseStrategy
    ) {
    }

    public function index(): void
    {
        $salles = $this->salleRepository->findAll();
        $reservations = $this->reservationRepository->findAll();
        $utilisateurs = $this->utilisateurRepository->findAll();

        $confirmees = array_values(array_filter(
            $reservations,
            static fn ($r): bool => $r->statut === Reservation::STATUT_CONFIRMEE
        ));

        $aujourdhui = array_values(array_filter(
            $confirmees,
            static fn ($r): bool => $r->date_debut->isToday()
        ));

        $aVenir = array_values(array_filter(
            $confirmees,
            static fn ($r): bool => $r->date_debut->isFuture() || $r->date_debut->isToday()
        ));
        usort($aVenir, static fn ($a, $b): int => $a->date_debut->timestamp <=> $b->date_debut->timestamp);
        $aVenir = array_slice($aVenir, 0, 8);

        $parSalle = [];
        foreach ($confirmees as $reservation) {
            $id = (int) $reservation->salle_id;
            if (!isset($parSalle[$id])) {
                $parSalle[$id] = [
                    'nom' => $reservation->salle->nom ?? ('Salle #' . $id),
                    'batiment' => $reservation->salle->batiment ?? '',
                    'total' => 0,
                ];
            }
            $parSalle[$id]['total']++;
        }
        usort($parSalle, static fn ($a, $b): int => $b['total'] <=> $a['total']);
        $sallesPopulaires = array_slice($parSalle, 0, 5);

        $recentes = $reservations;
        usort($recentes, static fn ($a, $b): int => $b->date_debut->timestamp <=> $a->date_debut->timestamp);
        $recentes = array_slice($recentes, 0, 8);

        echo $this->responseStrategy->render('admin/dashboard', [
            'stats' => [
                'totalSalles' => count($salles),
                'sallesActives' => count(array_filter($salles, static fn ($s): bool => (bool) $s->active)),
                'reservationsConfirmees' => count($confirmees),
                'reservationsAujourdhui' => count($aujourdhui),
                'utilisateurs' => count($utilisateurs),
                'admins' => count(array_filter($utilisateurs, static fn ($u): bool => $u->estAdministrateur())),
            ],
            'sallesPopulaires' => $sallesPopulaires,
            'aVenir' => $aVenir,
            'recentes' => $recentes,
        ]);
    }
}
