<?php

namespace App\Controller;

use App\DTO\PageResultat;
use App\Model\Reservation;
use App\Repository\ReservationRepositoryInterface;
use App\Repository\SalleRepositoryInterface;
use App\Response\ResponseStrategyInterface;

class HomeController
{
    private const PAR_PAGE = 6;

    public function __construct(
        private SalleRepositoryInterface $salleRepository,
        private ReservationRepositoryInterface $reservationRepository,
        private ResponseStrategyInterface $responseStrategy,
        private \App\Security\Authentification $authentification
    ) {
    }

    public function index(): void
    {
        $utilisateur = $this->authentification->utilisateur();
        if ($utilisateur !== null && $utilisateur->estAdministrateur()) {
            header('Location: /admin');
            exit;
        }

        $salles = $this->salleRepository->findAll();
        $reservations = $this->reservationRepository->findAll();

        $sallesActives = array_values(array_filter(
            $salles,
            static fn ($salle): bool => $salle->active
        ));

        $reservationsConfirmees = array_filter(
            $reservations,
            static fn ($reservation): bool => $reservation->statut === Reservation::STATUT_CONFIRMEE
        );

        $stats = [
            'totalSalles' => count($sallesActives),
            'capaciteTotale' => array_sum(array_map(
                static fn ($salle): int => (int) $salle->capacite,
                $sallesActives
            )),
            'reservationsConfirmees' => count($reservationsConfirmees),
        ];

        $page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;
        $total = count($sallesActives);
        $page = PageResultat::borner($page, $total, self::PAR_PAGE);
        $catalogue = array_slice($sallesActives, ($page - 1) * self::PAR_PAGE, self::PAR_PAGE);

        echo $this->responseStrategy->render('home', [
            'stats' => $stats,
            'catalogue' => $catalogue,
            'pagination' => new PageResultat($catalogue, $total, $page, self::PAR_PAGE),
        ]);
    }
}
