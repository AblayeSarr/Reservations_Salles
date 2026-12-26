<?php

namespace App\Controller;

use App\DTO\CreerReservationDTO;
use App\Exception\ReservationIntrouvableException;
use App\Exception\SalleIndisponibleException;
use App\Repository\ReservationRepositoryInterface;
use App\Repository\SalleRepositoryInterface;
use App\Response\ResponseStrategyInterface;
use App\Security\Authentification;
use App\Service\AnnulerReservationService;
use App\Service\CreerReservationService;
use App\Validation\ReservationValidator;

class ReservationController
{
    private const PAR_PAGE = 10;

    public function __construct(
        private ReservationRepositoryInterface $reservationRepository,
        private SalleRepositoryInterface $salleRepository,
        private ReservationValidator $reservationValidator,
        private CreerReservationService $creerReservationService,
        private AnnulerReservationService $annulerReservationService,
        private Authentification $authentification,
        private ResponseStrategyInterface $responseStrategy
    ) {
    }

    public function index(): void
    {
        $salleId = $this->salleIdDemandee();

        $salleFilter = $salleId === null
            ? null
            : $this->salleRepository->findById($salleId);

        $page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;

        $utilisateur = $this->authentification->utilisateur();
        $utilisateurId = ($utilisateur !== null && !$utilisateur->estAdministrateur()) ? (int) $utilisateur->id : null;
        $email = ($utilisateur !== null && !$utilisateur->estAdministrateur()) ? (string) $utilisateur->email : null;

        $pagination = $this->reservationRepository->paginate(
            $page,
            self::PAR_PAGE,
            $salleFilter?->id,
            $utilisateurId,
            $email
        );

        foreach ($pagination->elements as $reservation) {
            $reservation->masquerCoordonneesPour($utilisateur);
        }

        $this->render('reservation/index', [
            'pagination' => $pagination,
            'salles' => $this->salleRepository->findAll(),
            'salleFilter' => $salleFilter,
            'mesReservations' => $utilisateurId !== null,
        ]);
    }

    public function create(): void
    {
        $profil = $this->authentification->profil();

        $this->renderForm([
            'salle_id' => $this->salleIdDemandee(),
            'responsable' => $profil['nom'] ?? '',
            'email' => $profil['email'] ?? '',
        ]);
    }

    public function store(): void
    {
        $data = $_POST;

        $result = $this->reservationValidator->validate($data);

        if (!$result->isValid()) {
            http_response_code(422);

            $this->renderForm($data, $result->errors());

            return;
        }

        $validatedData = $result->data();
        $utilisateur = $this->authentification->utilisateur();

        $dto = CreerReservationDTO::builder()
            ->salleId($validatedData['salle_id'])
            ->utilisateurId($utilisateur?->id !== null ? (int) $utilisateur->id : null)
            ->responsable($validatedData['responsable'])
            ->email($validatedData['email'])
            ->motif($validatedData['motif'])
            ->dateDebut(new \DateTimeImmutable($validatedData['date_debut']))
            ->dateFin(new \DateTimeImmutable($validatedData['date_fin']))
            ->build();

        try {
            $reservation = $this->creerReservationService->creer($dto);
        } catch (
            SalleIndisponibleException
            | \InvalidArgumentException $exception
        ) {
            http_response_code(422);

            $this->renderForm($data, [], $exception->getMessage());

            return;
        }

        $_SESSION['success'] = 'Réservation confirmée.';

        header('Location: /reservations/' . $reservation->id);

        exit;
    }

    public function show(int $id): void
    {
        $reservation = $this->reservationRepository->findById($id);

        if ($reservation === null) {
            throw new ReservationIntrouvableException(
                'La réservation demandée est introuvable.'
            );
        }

        $this->render('reservation/show', [
            'reservation' => $reservation->masquerCoordonneesPour(
                $this->authentification->utilisateur()
            ),
        ]);
    }

    public function cancel(int $id): void
    {
        $utilisateur = $this->authentification->utilisateur();
        $this->annulerReservationService->annuler($id, $utilisateur);

        $_SESSION['success'] = 'La réservation a été annulée avec succès.';

        header('Location: /reservations');

        exit;
    }

    private function salleIdDemandee(): ?int
    {
        $salleId = filter_var($_GET['salle_id'] ?? null, FILTER_VALIDATE_INT);

        return $salleId === false ? null : $salleId;
    }

    private function renderForm(
        array $data,
        array $errors = [],
        ?string $globalError = null
    ): void {
        $this->render('reservation/form', [
            'salles' => array_filter(
                $this->salleRepository->findAll(),
                static fn ($salle): bool => $salle->active
            ),
            'data' => $data,
            'errors' => $errors,
            'globalError' => $globalError,
        ]);
    }

    private function render(string $view, array $data = []): void
    {
        echo $this->responseStrategy->render($view, $data);
    }
}
