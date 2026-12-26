<?php

namespace Tests\Integration;

use App\Service\ImageSalleService;
use PHPUnit\Framework\TestCase;

/** PHP doit laisser passer les fichiers que l'application annonce accepter. */
class ConfigurationPhpTest extends TestCase
{
    private const PHOTOS_PAR_FORMULAIRE = 8;

    public function test_les_limites_php_couvrent_celles_de_l_application(): void
    {
        $limites = $this->limitesEffectives();

        $this->assertSame(ImageSalleService::TAILLE_MAX, $limites['upload_max_filesize']);
        $this->assertGreaterThan(
            self::PHOTOS_PAR_FORMULAIRE * ImageSalleService::TAILLE_MAX,
            $limites['post_max_size']
        );
    }

    public function test_l_hebergement_mutualise_a_les_memes_limites(): void
    {
        $ini = parse_ini_file(dirname(__DIR__, 2) . '/public/.user.ini');

        $this->assertSame($this->limitesEffectives(), array_map('ini_parse_quantity', $ini));
    }

    /** @return array<string, int> valeurs lues par un vrai processus PHP */
    private function limitesEffectives(): array
    {
        $processus = proc_open(
            [PHP_BINARY, '-r', 'echo ini_get("upload_max_filesize"), " ", ini_get("post_max_size");'],
            [1 => ['pipe', 'w']],
            $tubes,
            null,
            ['PHP_INI_SCAN_DIR' => ':' . dirname(__DIR__, 2) . '/docker/php'] + getenv()
        );
        [$fichier, $formulaire] = explode(' ', (string) stream_get_contents($tubes[1]));
        proc_close($processus);

        return [
            'upload_max_filesize' => ini_parse_quantity($fichier),
            'post_max_size' => ini_parse_quantity($formulaire),
        ];
    }
}
