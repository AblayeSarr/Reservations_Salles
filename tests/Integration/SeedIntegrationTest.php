<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;

/** Exécute les vrais scripts, comme au démarrage du conteneur. */
class SeedIntegrationTest extends TestCase
{
    private string $base;

    protected function setUp(): void
    {
        $this->base = (string) tempnam(sys_get_temp_dir(), 'seed-');
    }

    protected function tearDown(): void
    {
        @unlink($this->base);
    }

    public function test_une_salle_renommee_n_est_pas_recreee(): void
    {
        $this->executer('migrate.php');
        $this->executer('seed.php');

        $pdo = new \PDO('sqlite:' . $this->base);
        $this->assertSame(5, (int) $pdo->query('SELECT COUNT(*) FROM salles')->fetchColumn());

        $pdo->exec("UPDATE salles SET nom = 'Salle renommée' WHERE nom = 'Salle B12'");
        $this->executer('seed.php');

        $noms = $pdo->query('SELECT nom FROM salles')->fetchAll(\PDO::FETCH_COLUMN);
        $this->assertCount(5, $noms);
        $this->assertNotContains('Salle B12', $noms);
    }

    private function executer(string $script): void
    {
        $processus = proc_open(
            [PHP_BINARY, dirname(__DIR__, 2) . '/database/' . $script],
            [1 => ['pipe', 'w'], 2 => ['redirect', 1]],
            $tubes,
            null,
            ['DB_DRIVER' => 'sqlite', 'DB_DATABASE' => $this->base] + getenv()
        );
        $sortie = stream_get_contents($tubes[1]);

        $this->assertSame(0, proc_close($processus), (string) $sortie);
    }
}
