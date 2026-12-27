<?php

namespace Tests\Integration;

use PHPUnit\Framework\TestCase;

/** Parcours HTTP complets sur un vrai serveur PHP et une base SQLite temporaire. */
class FormulaireExpireTest extends TestCase
{
    private const IDENTIFIANTS = ['email' => 'awa@example.com', 'mot_de_passe' => 'motdepasse1'];

    private static string $base;
    private static string $url;
    /** @var resource */
    private static $serveur;

    public static function setUpBeforeClass(): void
    {
        $racine = dirname(__DIR__, 2);
        self::$base = (string) tempnam(sys_get_temp_dir(), 'http-');
        $env = ['DB_DRIVER' => 'sqlite', 'DB_DATABASE' => self::$base, 'RESPONSE_FORMAT' => 'html'] + getenv();

        foreach ([['migrate.php'], ['creer_utilisateur.php', 'Awa Test', self::IDENTIFIANTS['email']]] as $commande) {
            $commande[0] = $racine . '/database/' . $commande[0];
            $p = proc_open([PHP_BINARY, ...$commande], [['pipe', 'r'], ['pipe', 'w'], ['redirect', 1]], $tubes, null, $env);
            fwrite($tubes[0], self::IDENTIFIANTS['mot_de_passe'] . "\n");
            fclose($tubes[0]);
            $sortie = stream_get_contents($tubes[1]);
            self::assertSame(0, proc_close($p), (string) $sortie);
        }

        $libre = stream_socket_server('tcp://127.0.0.1:0');
        $adresse = stream_socket_get_name($libre, false);
        fclose($libre);

        self::$url = 'http://' . $adresse;
        self::$serveur = proc_open(
            [PHP_BINARY, '-S', $adresse, '-t', $racine . '/public', $racine . '/public/index.php'],
            [1 => ['file', '/dev/null', 'w'], 2 => ['file', '/dev/null', 'w']],
            $tubes,
            null,
            $env
        );

        for ($i = 0; $i < 100 && @file_get_contents(self::$url . '/health') === false; $i++) {
            usleep(50_000);
        }
    }

    public static function tearDownAfterClass(): void
    {
        proc_terminate(self::$serveur);
        proc_close(self::$serveur);
        @unlink(self::$base);
    }

    public function test_connexion_normale(): void
    {
        [$cookie, $jeton] = $this->ouvrir('/connexion');

        $reponse = $this->requete('/connexion', $cookie, ['_csrf' => $jeton] + self::IDENTIFIANTS);

        $this->assertSame([302, '/'], [$reponse['statut'], $reponse['location']]);
    }

    public function test_un_formulaire_expire_est_rouvert_et_utilisable(): void
    {
        [, $jeton] = $this->ouvrir('/connexion');

        // Session perdue, comme après un redémarrage du serveur.
        $reponse = $this->requete('/connexion', 'PHPSESSID=sessionperdue', ['_csrf' => $jeton] + self::IDENTIFIANTS);
        $this->assertSame([303, '/connexion'], [$reponse['statut'], $reponse['location']]);

        [$cookie, $jeton, $page] = $this->ouvrir('/connexion', $reponse['cookie']);
        $this->assertStringContainsString('Le formulaire avait expiré', $page);

        $reponse = $this->requete('/connexion', $cookie, ['_csrf' => $jeton] + self::IDENTIFIANTS);
        $this->assertSame(302, $reponse['statut']);
    }

    public function test_le_retour_se_fait_vers_une_page_existante_du_site(): void
    {
        $cas = [
            self::$url . '/catalogue?type=cours' => '/catalogue?type=cours',
            'https://evil.example/piege' => '/',
            'https://evil.example//evil.example' => '/',
            '' => '/',
        ];

        foreach ($cas as $origine => $attendu) {
            $reponse = $this->requete('/deconnexion', '', ['_csrf' => 'faux'], $origine);
            $this->assertSame([303, $attendu], [$reponse['statut'], $reponse['location']], $origine);
        }
    }

    /** @return array{string, string, string} cookie, jeton et page */
    private function ouvrir(string $chemin, string $cookie = ''): array
    {
        $reponse = $this->requete($chemin, $cookie);
        preg_match('/name="_csrf" value="([^"]+)"/', $reponse['corps'], $jeton);

        return [$reponse['cookie'] ?: $cookie, $jeton[1], $reponse['corps']];
    }

    /** @return array{statut: int, location: ?string, cookie: string, corps: string} */
    private function requete(string $chemin, string $cookie, ?array $post = null, string $origine = ''): array
    {
        $entetes = ['Cookie: ' . $cookie];
        if ($origine !== '') {
            $entetes[] = 'Referer: ' . $origine;
        }
        if ($post !== null) {
            $entetes[] = 'Content-Type: application/x-www-form-urlencoded';
        }

        $corps = (string) file_get_contents(self::$url . $chemin, false, stream_context_create(['http' => [
            'method' => $post === null ? 'GET' : 'POST',
            'header' => $entetes,
            'content' => http_build_query($post ?? []),
            'follow_location' => 0,
            'ignore_errors' => true,
            'timeout' => 10,
        ]]));

        $resultat = ['statut' => (int) substr($http_response_header[0], 9, 3), 'location' => null, 'cookie' => '', 'corps' => $corps];
        foreach ($http_response_header as $ligne) {
            if (stripos($ligne, 'Location: ') === 0) {
                $resultat['location'] = substr($ligne, 10);
            } elseif (preg_match('/^Set-Cookie: (PHPSESSID=[^;]+)/i', $ligne, $m)) {
                $resultat['cookie'] = $m[1];
            }
        }

        return $resultat;
    }
}
