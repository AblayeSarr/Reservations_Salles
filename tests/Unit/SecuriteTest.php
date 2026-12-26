<?php

namespace Tests\Unit;

use App\Controller\ReservationController;
use App\Controller\SalleController;
use App\Exception\AccesRefuseException;
use App\Exception\AuthentificationRequiseException;
use App\Middleware\AccesMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Security\Authentification;
use App\Security\Csrf;
use App\Service\AuthentifierUtilisateurService;
use PHPUnit\Framework\TestCase;

class SecuriteTest extends TestCase
{
    private Authentification $authentification;
    private AccesMiddleware $acces;

    protected function setUp(): void
    {
        $_SESSION = [];
        $_POST = [];

        $this->authentification = new Authentification(
            new FakeUtilisateurRepository(),
            new Csrf()
        );

        $this->acces = new AccesMiddleware(
            $this->authentification,
            require dirname(__DIR__, 2) . '/config/acces.php'
        );
    }

    public function test_authentification_par_mot_de_passe(): void
    {
        $service = new AuthentifierUtilisateurService(
            new FakeUtilisateurRepository(),
            new FakeTentativeConnexionRepository()
        );

        $this->assertSame(2, $service->authentifier('compte2@universite.sn', 'motdepasse')?->id);
        $this->assertNull($service->authentifier('compte2@universite.sn', 'mauvais'));
        $this->assertNull($service->authentifier('inconnu@universite.sn', 'motdepasse'));
    }

    public function test_la_consultation_est_publique(): void
    {
        $this->expectNotToPerformAssertions();

        $this->acces->verifier('GET', [SalleController::class, 'index']);
    }

    public function test_reserver_exige_une_connexion(): void
    {
        $this->expectException(AuthentificationRequiseException::class);

        $this->acces->verifier('POST', [ReservationController::class, 'store']);
    }

    public function test_un_responsable_ne_gere_pas_les_salles(): void
    {
        $this->authentification->connecter((new FakeUtilisateurRepository())->findById(2));

        $this->acces->verifier('POST', [ReservationController::class, 'store']);

        $this->expectException(AccesRefuseException::class);

        $this->acces->verifier('POST', [SalleController::class, 'store']);
    }

    public function test_un_administrateur_gere_les_salles(): void
    {
        $this->expectNotToPerformAssertions();

        $this->authentification->connecter((new FakeUtilisateurRepository())->findById(1));

        $this->acces->verifier('POST', [SalleController::class, 'store']);
    }

    public function test_une_action_non_declaree_est_fermee(): void
    {
        $this->expectException(AuthentificationRequiseException::class);

        $this->acces->verifier('GET', [SalleController::class, 'actionOubliee']);
    }

    public function test_un_post_sans_jeton_csrf_est_refuse(): void
    {
        (new Csrf())->jeton();
        $_POST['_csrf'] = 'faux';

        $this->expectException(AccesRefuseException::class);

        (new CsrfMiddleware(new Csrf()))->verifier('POST', [SalleController::class, 'store']);
    }

    public function test_un_post_avec_jeton_csrf_est_accepte(): void
    {
        $this->expectNotToPerformAssertions();

        $_POST['_csrf'] = (new Csrf())->jeton();

        (new CsrfMiddleware(new Csrf()))->verifier('POST', [SalleController::class, 'store']);
    }

    public function test_un_envoi_trop_lourd_a_son_propre_message(): void
    {
        $_SERVER['CONTENT_LENGTH'] = (string) (ini_parse_quantity((string) ini_get('post_max_size')) + 1);

        try {
            $this->expectException(AccesRefuseException::class);
            $this->expectExceptionMessage('trop lourds');

            (new CsrfMiddleware(new Csrf()))->verifier('POST', [SalleController::class, 'store']);
        } finally {
            unset($_SERVER['CONTENT_LENGTH']);
        }
    }
}
