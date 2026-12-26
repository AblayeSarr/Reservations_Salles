<?php

namespace Tests\Unit;

use App\Model\Salle;
use App\Service\ImageSalleService;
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

    public function test_une_image_valide_est_enregistree_et_l_ancienne_supprimee(): void
    {
        $ancienNom = 'salle-' . str_repeat('a', 16) . '.jpg';
        if (!is_dir($this->dossier)) {
            mkdir($this->dossier, 0755, true);
        }
        $ancien = $this->dossier . '/' . $ancienNom;
        file_put_contents($ancien, 'ancienne image');

        $tmp = tempnam(sys_get_temp_dir(), 'salle-img-');
        file_put_contents($tmp, $this->pngFactice(400, 300));
        $this->fichiersCrees[] = $tmp;

        $resultat = $this->service->upload([
            'error' => UPLOAD_ERR_OK,
            'tmp_name' => $tmp,
            'size' => filesize($tmp),
        ], true, '/assets/salles/' . $ancienNom);

        $this->assertSame([], $resultat['errors']);
        $this->assertMatchesRegularExpression('#^/assets/salles/salle-[a-f0-9]{16}\.png$#', (string) $resultat['image']);
        $this->assertFileExists(dirname(__DIR__, 2) . '/public' . $resultat['image']);
        $this->assertFileDoesNotExist($ancien);
        $this->fichiersCrees[] = dirname(__DIR__, 2) . '/public' . $resultat['image'];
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
        $resultat = $this->service->traiter(null, 'https://exemple.com/photo.jpg', true, null);

        $this->assertSame([], $resultat['errors']);
        $this->assertSame('https://exemple.com/photo.jpg', $resultat['image']);
    }

    public function test_une_url_image_invalide_est_refusee(): void
    {
        $resultat = $this->service->traiter(null, 'javascript:alert(1)', true, null);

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
