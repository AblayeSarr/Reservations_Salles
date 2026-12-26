<?php

namespace App\Controller;

use App\DTO\CreerSalleDTO;
use App\Model\Salle;
use App\Repository\ReservationRepositoryInterface;
use App\Repository\SalleRepositoryInterface;
use App\Response\ResponseStrategyInterface;
use App\Service\ImageSalleService;
use App\Validation\SalleValidator;
use App\Repository\SalleImageRepository;

class SalleController
{
    private const PAR_PAGE = 10;

    public function __construct(
        private SalleRepositoryInterface $salleRepository,
        private ReservationRepositoryInterface $reservationRepository,
        private SalleValidator $salleValidator,
        private ResponseStrategyInterface $responseStrategy,
        private ImageSalleService $imageSalleService,
        private SalleImageRepository $salleImageRepository
    ) {
    }

    public function index(): void
    {
        $page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;

        $this->render('salle/index', [
            'pagination' => $this->salleRepository->paginate($page, self::PAR_PAGE),
            'imageService' => $this->imageSalleService,
        ]);
    }

    public function show(int $id): void
    {
        $salle = $this->salleRepository->findById($id);

        if ($salle === null) {
            $this->renderIntrouvable();

            return;
        }

        $galerie = $this->salleImageRepository->findBySalleId($id);
        $photo = $this->imageSalleService->resoudre($salle);
        if ($galerie === []) {
            $resolved = $this->imageSalleService->resoudreGalerie($salle);
            $galerie = array_map(static fn($p) => (object) ['chemin' => $p], $resolved);
        }

        $this->render('salle/show', [
            'salle' => $salle,
            'photo' => $photo,
            'galerie' => $galerie,
            'reservations' => $this->reservationRepository->findUpcomingBySalle(
                $id,
                new \DateTimeImmutable()
            ),
        ]);
    }

    public function create(): void
    {
        $this->renderForm([], []);
    }

    public function store(): void
    {
        $this->enregistrer(new Salle(), 'La salle a été créée avec succès.');
    }

    public function edit(int $id): void
    {
        $salle = $this->salleRepository->findById($id);

        if ($salle === null) {
            $this->renderIntrouvable();

            return;
        }

        $imageActuelle = is_string($salle->image) ? $salle->image : null;
        $galerie = $this->salleImageRepository->findBySalleId($id);
        $this->renderForm([
            'nom' => $salle->nom,
            'batiment' => $salle->batiment,
            'capacite' => $salle->capacite,
            'type' => $salle->type,
            'image' => $imageActuelle,
            'image_url' => ($imageActuelle !== null && $this->imageSalleService->estUrlImage($imageActuelle)) ? $imageActuelle : '',
            'active' => $salle->active,
        ], [], $salle, $galerie);
    }

    public function update(int $id): void
    {
        $salle = $this->salleRepository->findById($id);

        if ($salle === null) {
            $this->renderIntrouvable();

            return;
        }

        $this->enregistrer($salle, 'La salle a été modifiée avec succès.');
    }

    public function toggle(int $id): void
    {
        $salle = $this->salleRepository->findById($id);

        if ($salle === null) {
            $this->renderIntrouvable();

            return;
        }

        $salle->active = !$salle->active;
        $this->salleRepository->save($salle);

        $_SESSION['success'] = $salle->active
            ? 'La salle est maintenant active.'
            : 'La salle a été désactivée.';

        $redirect = $_POST['redirect'] ?? ('/salles/' . $salle->id);
        if (!is_string($redirect) || !str_starts_with($redirect, '/salles')) {
            $redirect = '/salles/' . $salle->id;
        }

        header('Location: ' . $redirect);
        exit;
    }

    private function enregistrer(Salle $salle, string $messageSucces): void
    {
        $data = $_POST;

        // Une case à cocher absente de la requête signifie « non cochée ».
        $data['active'] ??= '0';

        $estCreation = !$salle->exists;
        $result = $this->salleValidator->validate($data);
        $upload = $this->imageSalleService->traiter(
            $_FILES['image'] ?? null,
            isset($data['image_url']) && is_string($data['image_url']) ? $data['image_url'] : null,
            $estCreation,
            $estCreation ? null : (is_string($salle->image) ? $salle->image : null)
        );

        $galerieExistante = [];
        if (!$estCreation) {
            $postedKeep = $data['photos_keep'] ?? null;
            if (is_array($postedKeep)) {
                $galerieExistante = array_values(array_filter(array_map(
                    static fn($v) => is_string($v) ? trim($v) : '',
                    $postedKeep
                ), static fn($v) => $v !== ''));
            } else {
                $galerieExistante = array_map(
                    static fn($img) => (string) $img->chemin,
                    $this->salleImageRepository->findBySalleId((int) $salle->id)
                );
            }
        }
        $fichiersGalerie = $this->imageSalleService->normaliserFichiersMultiples($_FILES['photos'] ?? null);
        $urlsGalerie = isset($data['photos_urls']) && is_string($data['photos_urls']) ? $data['photos_urls'] : '';
        $galerieResult = $this->imageSalleService->traiterGalerie($fichiersGalerie, $urlsGalerie, $galerieExistante, 7);

        $errors = $result->errors();
        foreach ($upload['errors'] as $champ => $messages) {
            $errors[$champ] = array_merge($errors[$champ] ?? [], $messages);
        }
        if ($galerieResult['errors'] !== []) {
            $errors['photos'] = array_merge($errors['photos'] ?? [], $galerieResult['errors']);
        }

        if (!$result->isValid() || $upload['errors'] !== [] || $galerieResult['errors'] !== []) {
            http_response_code(422);

            $this->renderForm(
                $data,
                $errors,
                $estCreation ? null : $salle,
                $estCreation ? [] : $this->salleImageRepository->findBySalleId((int) $salle->id)
            );

            return;
        }

        $validatedData = $result->data();

        $coverCandidate = $upload['image'] ?? (is_string($salle->image) ? $salle->image : null);
        $imagesFinales = $galerieResult['images'];
        if (is_string($coverCandidate) && $coverCandidate !== '') {
            array_unshift($imagesFinales, $coverCandidate);
        }
        $imagesFinales = array_values(array_unique(array_filter($imagesFinales, fn($v) => is_string($v) && $v !== '')));
        $imagesFinales = array_slice($imagesFinales, 0, 7);

        // 3 à 7 images recommandées (préférence utilisateur) ; maximum 7 appliqué.

        $dto = CreerSalleDTO::builder()
            ->nom($validatedData['nom'])
            ->batiment($validatedData['batiment'])
            ->capacite($validatedData['capacite'])
            ->type($validatedData['type'])
            ->active($validatedData['active'])
            ->image($upload['image'])
            ->build();

        $salle->nom = $dto->getNom();
        $salle->batiment = $dto->getBatiment();
        $salle->capacite = $dto->getCapacite();
        $salle->type = $dto->getType();
        $salle->active = $dto->isActive();
        if ($dto->getImage() !== null) {
            $salle->image = $dto->getImage();
        }

        $salle = $this->salleRepository->save($salle);

        $cover = is_string($salle->image) ? $salle->image : null;
        if ($cover !== null && $cover !== '' && !in_array($cover, $imagesFinales, true)) {
            array_unshift($imagesFinales, $cover);
            $imagesFinales = array_values(array_unique($imagesFinales));
            $imagesFinales = array_slice($imagesFinales, 0, 7);
        }

        $this->salleImageRepository->remplacerPourSalle((int) $salle->id, $imagesFinales);

        $_SESSION['success'] = $messageSucces;

        header('Location: /salles/' . $salle->id);

        exit;
    }

    private function renderForm(array $data, array $errors, ?Salle $salle = null, array $galerie = []): void
    {
        $this->render('salle/form', [
            'data' => $data,
            'errors' => $errors,
            'mode' => $salle === null ? 'create' : 'edit',
            'salle' => $salle,
            'imageAffichee' => $salle === null ? null : $this->imageSalleService->resoudre($salle),
            'galerie' => $galerie,
            'types' => Salle::TYPES,
        ]);
    }

    private function renderIntrouvable(): void
    {
        http_response_code(404);

        $this->render('error/404', [
            'message' => 'La salle demandée est introuvable.',
        ]);
    }

    private function render(string $view, array $data = []): void
    {
        echo $this->responseStrategy->render($view, $data);
    }
}
