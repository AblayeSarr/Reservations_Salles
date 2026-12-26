<?php

namespace Tests\Unit;

use App\Model\Salle;
use App\Service\ImageSalleService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ImageSalleServiceTest extends TestCase
{
    private ImageSalleService $service;
    private string $dossier;
    /** @var list<string> */
    private array $fichiersCrees = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ImageSalleService();
        $this->dossier = $this->service->dossierAbsolu();
    }

    protected function tearDown(): void
    {
        foreach ($this->fichiersCrees as $chemin) {
            if (is_file($chemin)) {
                @unlink($chemin);
            }
        }
        parent::tearDown();
    }

    public function test_une_image_est_obligatoire_a_la_creation(): void
    {
        $resultat = $this->service->upload(null, true);

        $this->assertNull($resultat['image']);
        $this->assertArrayHasKey('image', $resultat['errors']);
    }

    public function test_l_image_est_facultative_en_modification(): void
    {
        $resultat = $this->service->upload(null, false);

        $this->assertNull($resultat['image']);
        $this->assertSame([], $resultat['errors']);
    }

    public function test_un_format_non_image_est_refuse(): void
    {
        $tmp = tempnam(sys_get_temp_dir(), 'salle-texte-');
        file_put_contents($tmp, 'ceci nest pas une image');
        $this->fichiersCrees[] = $tmp;

        $resultat = $this->service->upload([
            'error' => UPLOAD_ERR_OK,
            'tmp_name' => $tmp,
            'size' => filesize($tmp),
        ], true);

        $this->assertNull($resultat['image']);
        $this->assertArrayHasKey('image', $resultat['errors']);
    }

    public function test_une_image_valide_est_enregistree_sans_toucher_a_l_ancienne(): void
    {
        $ancienNom = 'salle-' . str_repeat('a', 16) . '.jpg';
        if (!is_dir($this->dossier)) {
            mkdir($this->dossier, 0755, true);
        }
        $ancien = $this->dossier . '/' . $ancienNom;
        file_put_contents($ancien, 'ancienne image');
        $this->fichiersCrees[] = $ancien;

        $tmp = tempnam(sys_get_temp_dir(), 'salle-img-');
        file_put_contents($tmp, $this->pngFactice(400, 300));
        $this->fichiersCrees[] = $tmp;

        $resultat = $this->service->upload([
            'error' => UPLOAD_ERR_OK,
            'tmp_name' => $tmp,
            'size' => filesize($tmp),
        ], true);

        $this->assertSame([], $resultat['errors']);
        $this->assertMatchesRegularExpression('#^/assets/salles/salle-[a-f0-9]{16}\.png$#', (string) $resultat['image']);
        $this->assertFileExists(dirname(__DIR__, 2) . '/public' . $resultat['image']);
        $this->assertFileExists($ancien);
        $this->fichiersCrees[] = dirname(__DIR__, 2) . '/public' . $resultat['image'];
    }

    public function test_seules_les_images_inutilisees_sont_supprimees(): void
    {
        if (!is_dir($this->dossier)) {
            mkdir($this->dossier, 0755, true);
        }
        $chemins = [];
        foreach (['c', 'd'] as $lettre) {
            $nom = 'salle-' . str_repeat($lettre, 16) . '.jpg';
            file_put_contents($this->dossier . '/' . $nom, 'image');
            $this->fichiersCrees[] = $this->dossier . '/' . $nom;
            $chemins[] = '/assets/salles/' . $nom;
        }

        $this->service->supprimerInutilisees(
            [...$chemins, null, 'https://exemple.com/a.jpg', '/assets/catalogue-cours.jpg'],
            [$chemins[1]]
        );

        $public = dirname(__DIR__, 2) . '/public';
        $this->assertFileDoesNotExist($public . $chemins[0]);
        $this->assertFileExists($public . $chemins[1]);
        $this->assertFileExists($public . '/assets/catalogue-cours.jpg');
    }

    public function test_la_limite_est_de_4_mo_par_photo(): void
    {
        $limite = 4 * 1024 * 1024;

        foreach ([3 * 1024 * 1024 => true, $limite => true, $limite + 1 => false] as $taille => $acceptee) {
            $tmp = (string) tempnam(sys_get_temp_dir(), 'salle-img-');
            $this->fichiersCrees[] = $tmp;
            file_put_contents($tmp, str_pad($this->pngFactice(400, 300), $taille, "\0"));

            $resultat = $this->service->upload([
                'error' => UPLOAD_ERR_OK,
                'tmp_name' => $tmp,
                'size' => $taille,
            ], true);

            if ($resultat['image'] !== null) {
                $this->fichiersCrees[] = dirname(__DIR__, 2) . '/public' . $resultat['image'];
            }

            $this->assertSame($acceptee, $resultat['image'] !== null, "Taille : {$taille}");
        }
    }

    /** @return array<string, array{?string, ?string, list<string>, list<string>, ?string, list<string>}> */
    public static function compositions(): array
    {
        [$a, $b, $c] = ['https://exemple.com/a.jpg', 'https://exemple.com/b.jpg', 'https://exemple.com/c.jpg'];
        $locale = '/assets/catalogue-cours.jpg';

        // couverture envoyée, couverture actuelle, galerie avant, galerie après => couverture, images
        return [
            'création' => [$a, null, [], [$b], $a, [$a, $b]],
            'rien ne change' => [null, $a, [$a, $b], [$a, $b], $a, [$a, $b]],
            'photo décochée' => [null, $a, [$a, $b], [$a], $a, [$a]],
            'couverture décochée' => [null, $a, [$a, $b, $c], [$b, $c], $b, [$b, $c]],
            'couverture décochée, URL préremplie' => [$a, $a, [$a, $b], [$b], $b, [$b]],
            'tout décoché' => [null, $a, [$a, $b], [], null, []],
            'tout décoché, URL préremplie' => [$a, $a, [$a, $b], [], null, []],
            'tout décoché avec nouvelle couverture' => [$c, $a, [$a, $b], [], $c, [$c]],
            'couverture remplacée, ancienne conservée' => [$c, $a, [$a, $b], [$a, $b], $c, [$c, $a, $b]],
            'couverture absente de la galerie' => [null, $a, [$b], [], $a, [$a]],
            'illustration fournie jamais promue' => [null, $a, [$a, $locale], [$locale], null, [$locale]],
        ];
    }

    #[DataProvider('compositions')]
    public function test_composition_des_photos(
        ?string $envoyee,
        ?string $actuelle,
        array $avant,
        array $apres,
        ?string $couverture,
        array $images
    ): void {
        $this->assertSame(
            ['couverture' => $couverture, 'images' => $images],
            $this->service->composerPhotos($envoyee, $actuelle, $avant, $apres)
        );
    }

    private function pngFactice(int $largeur, int $hauteur): string
    {
        $ihdr = pack('NNCCCCC', $largeur, $hauteur, 8, 2, 0, 0, 0);

        return "\x89PNG\r\n\x1a\n"
            . pack('N', 13) . 'IHDR' . $ihdr . pack('N', crc32('IHDR' . $ihdr));
    }

    public function test_la_resolution_priorise_l_image_de_la_salle(): void
    {
        $salle = new Salle([
            'id' => 999,
            'nom' => 'Nouvelle salle',
            'type' => 'cours',
            'image' => '/assets/salles/salle-' . str_repeat('b', 16) . '.jpg',
        ]);

        $this->assertSame($salle->image, $this->service->resoudre($salle));
    }

    public function test_la_resolution_reste_disponible_pour_les_salles_sans_image(): void
    {
        $salle = new Salle(['id' => 3, 'nom' => 'Laboratoire Chimie', 'type' => 'laboratoire']);

        $this->assertSame('/assets/catalogue-laboratoire.jpg', $this->service->resoudre($salle));

        $nouvelle = new Salle(['id' => 500, 'nom' => 'Salle Test', 'type' => 'reunion']);
        $this->assertSame('/assets/catalogue-reunion.jpg', $this->service->resoudre($nouvelle));
    }

    public function test_une_url_image_valide_est_acceptee(): void
    {
        $resultat = $this->service->traiter(null, 'https://exemple.com/photo.jpg', true);

        $this->assertSame([], $resultat['errors']);
        $this->assertSame('https://exemple.com/photo.jpg', $resultat['image']);
    }

    public function test_une_url_image_invalide_est_refusee(): void
    {
        $resultat = $this->service->traiter(null, 'javascript:alert(1)', true);

        $this->assertNull($resultat['image']);
        $this->assertArrayHasKey('image', $resultat['errors']);
    }

    public function test_la_resolution_accepte_une_url_http(): void
    {
        $salle = new Salle(['id' => 999, 'nom' => 'Salle URL', 'type' => 'cours', 'image' => 'https://exemple.com/salle.png']);
        $this->assertSame('https://exemple.com/salle.png', $this->service->resoudre($salle));
    }
}

namespace App\Service;

// Substituts de test pour simuler un téléversement HTTP sans serveur web.
function is_uploaded_file(string $filename): bool
{
    return is_file($filename);
}

function move_uploaded_file(string $from, string $to): bool
{
    return rename($from, $to);
}
