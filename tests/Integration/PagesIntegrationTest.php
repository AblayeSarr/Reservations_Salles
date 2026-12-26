<?php

namespace Tests\Integration;

use App\Controller\ReservationController;
use App\Controller\SalleController;
use App\Model\Reservation;
use App\Model\Salle;
use App\Model\SalleImage;
use App\Model\Utilisateur;
use App\Security\Authentification;
use DI\Container;
use DI\ContainerBuilder;
use Illuminate\Database\Capsule\Manager as Capsule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Rend les vraies pages HTML, avec le conteneur de l'application. */
class PagesIntegrationTest extends TestCase
{
    private const NOM = 'Awa Ndiaye';
    private const EMAIL = 'awa@universite.sn';

    private Container $conteneur;
    private Salle $salle;
    private Reservation $reservation;
    private ?string $photo = null;

    protected function setUp(): void
    {
        $_SESSION = $_POST = $_GET = $_FILES = [];

        $racine = dirname(__DIR__, 2);
        $this->conteneur = (new ContainerBuilder())
            ->addDefinitions(require $racine . '/config/container.php')
            ->build();
        $capsule = $this->conteneur->get(Capsule::class);

        foreach (glob($racine . '/database/migrations/*.php') as $migration) {
            (require $migration)->up($capsule);
        }

        $this->compte('auteur', self::EMAIL, Utilisateur::ROLE_RESPONSABLE);
        $this->compte('autre', 'autre@universite.sn', Utilisateur::ROLE_RESPONSABLE);
        $this->compte('admin', 'admin@universite.sn', Utilisateur::ROLE_ADMINISTRATEUR);

        $this->salle = Salle::create([
            'nom' => 'Salle Test', 'batiment' => 'Bâtiment Test',
            'capacite' => 30, 'type' => 'cours', 'active' => true,
        ]);
        $this->reservation = Reservation::create([
            'salle_id' => $this->salle->id,
            'utilisateur_id' => Utilisateur::query()->where('nom', 'auteur')->value('id'),
            'responsable' => self::NOM, 'email' => self::EMAIL, 'motif' => 'Cours de chimie',
            'date_debut' => '2030-09-10 10:00:00', 'date_fin' => '2030-09-10 12:00:00',
            'statut' => Reservation::STATUT_CONFIRMEE,
        ]);
    }

    protected function tearDown(): void
    {
        $_SESSION = $_POST = $_GET = $_FILES = [];
        http_response_code(200);

        if ($this->photo !== null) {
            @unlink($this->photo);
        }
    }

    /** @return array<string, array{?string, bool}> */
    public static function visiteurs(): array
    {
        return [
            'anonyme' => [null, false],
            'autre responsable' => ['autre', false],
            'auteur' => ['auteur', true],
            'administrateur' => ['admin', true],
        ];
    }

    #[DataProvider('visiteurs')]
    public function test_les_coordonnees_sont_reservees_a_l_auteur_et_aux_admins(?string $compte, bool $visibles): void
    {
        $this->connecter($compte);

        $detail = $this->rendre(ReservationController::class, 'show', $this->reservation->id);
        $salle = $this->rendre(SalleController::class, 'show', $this->salle->id);

        // Le créneau reste visible de tous.
        $this->assertStringContainsString('Cours de chimie', $detail);
        $this->assertStringContainsString('Cours de chimie', $salle);

        $this->assertSame($visibles, str_contains($detail, self::NOM));
        $this->assertSame($visibles, str_contains($detail, self::EMAIL));
        $this->assertSame($visibles, str_contains($salle, self::NOM));
    }

    public function test_la_liste_publique_masque_les_coordonnees(): void
    {
        $liste = $this->rendre(ReservationController::class, 'index');

        $this->assertStringContainsString('Cours de chimie', $liste);
        $this->assertStringNotContainsString(self::NOM, $liste);
        $this->assertStringNotContainsString(self::EMAIL, $liste);

        $this->connecter('admin');
        $this->assertStringContainsString(self::EMAIL, $this->rendre(ReservationController::class, 'index'));
    }

    public function test_une_modification_refusee_conserve_la_photo(): void
    {
        $chemin = '/assets/salles/salle-' . str_repeat('e', 16) . '.jpg';
        $this->photo = dirname(__DIR__, 2) . '/public' . $chemin;
        if (!is_dir(dirname($this->photo))) {
            mkdir(dirname($this->photo), 0755, true);
        }
        file_put_contents($this->photo, 'photo');

        $this->salle->image = $chemin;
        $this->salle->save();
        SalleImage::create(['salle_id' => $this->salle->id, 'chemin' => $chemin, 'position' => 1]);

        $this->connecter('admin');
        $_POST = [
            'nom' => '', 'batiment' => 'Bâtiment Test', 'capacite' => '30', 'type' => 'cours',
            'image_url' => 'https://exemple.com/nouvelle.jpg',
        ];

        $page = $this->rendre(SalleController::class, 'update', $this->salle->id);

        $this->assertStringContainsString('Ce champ est obligatoire.', $page);
        $this->assertFileExists($this->photo);
        $this->assertSame($chemin, $this->salle->refresh()->image);
    }

    public function test_le_formulaire_transmet_et_conserve_les_photos_decochees(): void
    {
        $urls = ['https://exemple.com/a.jpg', 'https://exemple.com/b.jpg'];
        foreach ($urls as $i => $url) {
            SalleImage::create(['salle_id' => $this->salle->id, 'chemin' => $url, 'position' => $i + 1]);
        }
        $this->connecter('admin');

        $page = $this->rendre(SalleController::class, 'edit', $this->salle->id);

        // Sans ce champ vide, « tout décoché » ne serait pas transmis par le navigateur.
        $this->assertStringContainsString('<input type="hidden" name="photos_keep[]" value="">', $page);
        $this->assertSame($urls, $this->photosCochees($page));

        // Erreur de saisie : le choix de l'utilisateur est conservé.
        $_POST = [
            'nom' => '', 'batiment' => 'Bâtiment Test', 'capacite' => '30', 'type' => 'cours',
            'photos_keep' => ['', $urls[1]],
        ];
        $page = $this->rendre(SalleController::class, 'update', $this->salle->id);

        $this->assertSame([$urls[1]], $this->photosCochees($page));
        $this->assertSame(2, SalleImage::query()->count());
    }

    /** @return list<string> */
    private function photosCochees(string $page): array
    {
        preg_match_all('/type="checkbox" name="photos_keep\\[\\]" value="([^"]*)" checked/', $page, $resultats);

        return $resultats[1];
    }

    private function compte(string $nom, string $email, string $role): void
    {
        $utilisateur = new Utilisateur(['nom' => $nom, 'email' => $email]);
        $utilisateur->mot_de_passe = 'inutilisé';
        $utilisateur->role = $role;
        $utilisateur->save();
    }

    private function connecter(?string $nom): void
    {
        if ($nom !== null) {
            $this->conteneur->get(Authentification::class)
                ->connecter(Utilisateur::query()->where('nom', $nom)->firstOrFail());
        }
    }

    private function rendre(string $controleur, string $action, mixed ...$arguments): string
    {
        ob_start();

        try {
            $this->conteneur->get($controleur)->$action(...$arguments);

            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }
}
