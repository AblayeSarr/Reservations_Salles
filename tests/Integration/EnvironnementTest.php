<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;

/** Lit la configuration avec le vrai config/env.php, dans un dossier temporaire. */
class EnvironnementTest extends TestCase
{
    private string $dossier;

    protected function setUp(): void
    {
        $this->dossier = sys_get_temp_dir() . '/env-' . bin2hex(random_bytes(6));
        mkdir($this->dossier . '/config', 0700, true);
        copy(dirname(__DIR__, 2) . '/config/env.php', $this->dossier . '/config/env.php');
    }

    protected function tearDown(): void
    {
        foreach (['/.env', '/config/secrets.php', '/config/env.php'] as $fichier) {
            if (is_file($this->dossier . $fichier)) {
                unlink($this->dossier . $fichier);
            }
        }
        rmdir($this->dossier . '/config');
        rmdir($this->dossier);
    }

    public function test_le_fichier_env_est_lu(): void
    {
        file_put_contents($this->dossier . '/.env', <<<'ENV'
            # commentaire
            TEST_SIMPLE=valeur
            TEST_GUILLEMETS="avec espaces # et dièse"
            TEST_LITTERAL='pa$$e#mot"${TEST_SIMPLE}'
            TEST_REFERENCE="${TEST_SIMPLE}-suite"
            TEST_VIDE=
            ENV);

        $this->assertSame([
            'TEST_SIMPLE' => 'valeur',
            'TEST_GUILLEMETS' => 'avec espaces # et dièse',
            'TEST_LITTERAL' => 'pa$$e#mot"${TEST_SIMPLE}',
            'TEST_REFERENCE' => 'valeur-suite',
            'TEST_VIDE' => '',
            'TEST_ABSENT' => 'defaut',
        ], $this->lire([
            'TEST_SIMPLE', 'TEST_GUILLEMETS', 'TEST_LITTERAL', 'TEST_REFERENCE', 'TEST_VIDE', 'TEST_ABSENT',
        ]));
    }

    public function test_les_variables_systeme_puis_les_secrets_sont_prioritaires(): void
    {
        file_put_contents($this->dossier . '/.env', "TEST_A=env\nTEST_B=env\nTEST_C=env\n");
        file_put_contents(
            $this->dossier . '/config/secrets.php',
            "<?php return ['TEST_A' => 'secrets', 'TEST_B' => 'secrets'];"
        );

        $this->assertSame(
            ['TEST_A' => 'systeme', 'TEST_B' => 'secrets', 'TEST_C' => 'env'],
            $this->lire(['TEST_A', 'TEST_B', 'TEST_C'], ['TEST_A' => 'systeme'])
        );
    }

    public function test_aucun_fichier_n_est_obligatoire(): void
    {
        $this->assertSame(['TEST_A' => 'defaut'], $this->lire(['TEST_A']));
    }

    /**
     * @param list<string> $noms
     * @param array<string, string> $systeme
     * @return array<string, string>
     */
    private function lire(array $noms, array $systeme = []): array
    {
        $code = 'require $argv[1]; $env = require $argv[2]; $r = [];'
            . 'foreach (array_slice($argv, 3) as $nom) { $r[$nom] = $env($nom, "defaut"); }'
            . 'echo json_encode($r);';

        $processus = proc_open(
            [
                PHP_BINARY, '-r', $code, '--',
                dirname(__DIR__, 2) . '/vendor/autoload.php',
                $this->dossier . '/config/env.php',
                ...$noms,
            ],
            [1 => ['pipe', 'w']],
            $tubes,
            null,
            $systeme + getenv()
        );
        $sortie = (string) stream_get_contents($tubes[1]);

        $this->assertSame(0, proc_close($processus), $sortie);

        return json_decode($sortie, true, 512, JSON_THROW_ON_ERROR);
    }
}
