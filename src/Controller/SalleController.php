<?php

namespace App\Controller;

use App\DTO\CreerSalleDTO;
use App\Model\Salle;
use App\Repository\ReservationRepositoryInterface;
use App\Repository\SalleRepositoryInterface;
use App\Response\ResponseStrategyInterface;
use App\Security\Authentification;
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
        private SalleImageRepository $salleImageRepository,
        private Authentification $authentification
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

        $utilisateur = $this->authentification->utilisateur();
        $reservations = $this->reservationRepository->findUpcomingBySalle($id, new \DateTimeImmutable());

        foreach ($reservations as $reservation) {
            $reservation->masquerCoordonneesPour($utilisateur);
        }

        $this->render('salle/show', [
            'salle' => $salle,
            'photo' => $photo,
            'galerie' => $galerie,
            'reservations' => $reservations,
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
            $estCreation
        );

        $couvertureActuelle = is_string($salle->image) && $salle->image !== '' ? $salle->image : null;
        $galerieAvant = $estCreation ? [] : array_map(
            static fn ($img): string => (string) $img->chemin,
            $this->salleImageRepository->findBySalleId((int) $salle->id)
        );
        $imagesAvant = [$couvertureActuelle, ...$galerieAvant];

        // Champ absent : la galerie n'était pas affichée, on garde tout. Le formulaire
        // envoie toujours une valeur vide, même si toutes les photos sont décochées.
        $galerieExistante = $galerieAvant;
        if (!$estCreation && is_array($data['photos_keep'] ?? null)) {
            $galerieExistante = array_values(array_filter(array_map(
                static fn ($v): string => is_string($v) ? trim($v) : '',
                $data['photos_keep']
            ), static fn (string $v): bool => $v !== ''));
        }

        $fichiersGalerie = $this->imageSalleService->normaliserFichiersMultiples($_FILES['photos'] ?? null);
        $urlsGalerie = isset($data['photos_urls']) && is_string($data['photos_urls']) ? $data['photos_urls'] : '';
        $galerieResult = $this->imageSalleService->traiterGalerie($fichiersGalerie, $urlsGalerie, $galerieExistante, 7);

        $imagesNouvelles = [$upload['image'], ...$galerieResult['televersees']];

        $errors = $result->errors();
        foreach ($upload['errors'] as $champ => $messages) {
            $errors[$champ] = array_merge($errors[$champ] ?? [], $messages);
        }
        if ($galerieResult['errors'] !== []) {
            $errors['photos'] = array_merge($errors['photos'] ?? [], $galerieResult['errors']);
        }

        if (!$result->isValid() || $upload['errors'] !== [] || $galerieResult['errors'] !== []) {
            // Rien n'est enregistré : seuls les fichiers de cette requête sont retirés.
            $this->imageSalleService->supprimerInutilisees($imagesNouvelles, $imagesAvant);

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

        $photos = $this->imageSalleService->composerPhotos(
            $upload['image'],
            $couvertureActuelle,
            $galerieAvant,
            $galerieResult['images']
        );

        // 3 à 7 images recommandées (préférence utilisateur) ; maximum 7 appliqué.

        $dto = CreerSalleDTO::builder()
            ->nom($validatedData['nom'])
            ->batiment($validatedData['batiment'])
            ->capacite($validatedData['capacite'])
            ->type($validatedData['type'])
            ->active($validatedData['active'])
            ->image($photos['couverture'])
            ->build();

        $salle->nom = $dto->getNom();
        $salle->batiment = $dto->getBatiment();
        $salle->capacite = $dto->getCapacite();
        $salle->type = $dto->getType();
        $salle->active = $dto->isActive();
        $salle->image = $dto->getImage();

        $salle = $this->salleRepository->save($salle);

        $this->salleImageRepository->remplacerPourSalle((int) $salle->id, $photos['images']);

        // Seulement une fois la base à jour, pour ne jamais perdre une photo encore utilisée.
        $this->imageSalleService->supprimerInutilisees([...$imagesAvant, ...$imagesNouvelles], $photos['images']);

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
