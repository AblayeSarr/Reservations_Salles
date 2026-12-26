<?php

use App\Application;
use App\Controller\AdminController;
use App\Controller\ConnexionController;
use App\Controller\HomeController;
use App\Controller\InscriptionController;
use App\Controller\ReservationController;
use App\Controller\SalleController;
use App\Controller\UtilisateurController;
use App\Repository\ReservationRepository;
use App\Repository\ReservationRepositoryInterface;
use App\Repository\SalleRepository;
use App\Repository\SalleRepositoryInterface;
use App\Repository\TentativeConnexionRepository;
use App\Repository\TentativeConnexionRepositoryInterface;
use App\Repository\UtilisateurRepository;
use App\Repository\UtilisateurRepositoryInterface;
use App\Middleware\AccesMiddleware;
use App\Middleware\CsrfMiddleware;
use App\Security\Authentification;
use App\Service\AnnulerReservationService;
use App\Service\CreerReservationService;
use App\Service\ImageSalleService;
use App\Validation\ReservationValidator;
use App\Validation\SalleValidator;
use App\Response\HtmlResponseStrategy;
use App\Response\JsonResponseStrategy;
use App\Response\ResponseStrategyInterface;
use App\View\ViewRenderer;
use FastRoute\Dispatcher;
use Illuminate\Database\Capsule\Manager as Capsule;

use function DI\autowire;
use function DI\factory;
use function FastRoute\simpleDispatcher;

use App\Factory\ReservationFactory;
use App\Factory\ReservationFactoryInterface;

$env = require __DIR__ . '/env.php';

return [

    SalleRepositoryInterface::class => autowire(SalleRepository::class),
    ReservationRepositoryInterface::class => autowire(ReservationRepository::class),
    UtilisateurRepositoryInterface::class => autowire(UtilisateurRepository::class),
    TentativeConnexionRepositoryInterface::class => autowire(TentativeConnexionRepository::class),
    SalleValidator::class => autowire(SalleValidator::class),
    ReservationValidator::class => autowire(ReservationValidator::class),
    \App\Validation\InscriptionValidator::class => autowire(\App\Validation\InscriptionValidator::class),
    ReservationFactoryInterface::class => autowire(ReservationFactory::class),
    CreerReservationService::class => autowire(CreerReservationService::class),
    AnnulerReservationService::class => autowire(AnnulerReservationService::class),
    ImageSalleService::class => autowire(ImageSalleService::class),
    \App\Service\InscrireUtilisateurService::class => autowire(\App\Service\InscrireUtilisateurService::class),
    ConnexionController::class => autowire(ConnexionController::class),
    InscriptionController::class => autowire(InscriptionController::class),
    HomeController::class => autowire(HomeController::class),
    SalleController::class => autowire(SalleController::class),
    ReservationController::class => autowire(ReservationController::class),
    AdminController::class => autowire(AdminController::class),
    UtilisateurController::class => autowire(UtilisateurController::class),
    AccesMiddleware::class => factory(
        function (Authentification $authentification): AccesMiddleware {
            return new AccesMiddleware(
                $authentification,
                require __DIR__ . '/acces.php'
            );
        }
    ),

    ViewRenderer::class => factory(
        function (): ViewRenderer {
            return new ViewRenderer(dirname(__DIR__) . '/templates');
        }
    ),

    ResponseStrategyInterface::class => factory(
        function (
            HtmlResponseStrategy $html,
            JsonResponseStrategy $json
        ) use ($env): ResponseStrategyInterface {
            $strategies = [
                'html' => $html,
                'json' => $json,
            ];

            return $strategies[$env('RESPONSE_FORMAT', 'html')] ?? $html;
        }
    ),

    Application::class => factory(
        function (
            Dispatcher $dispatcher,
            \Psr\Container\ContainerInterface $container,
            Capsule $capsule,
            ResponseStrategyInterface $responseStrategy,
            CsrfMiddleware $csrf,
            AccesMiddleware $acces
        ) use ($env): Application {
            return new Application(
                $dispatcher,
                function (string $controllerClass) use ($container): object {
                    return $container->get($controllerClass);
                },
                $capsule,
                $responseStrategy,
                [$acces, $csrf],
                filter_var($env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOL)
            );
        }
    ),

    Dispatcher::class => factory(
        function (): Dispatcher {
            return simpleDispatcher(
                require dirname(__DIR__) . '/routes/web.php'
            );
        }
    ),

    Capsule::class => factory(
        function (): Capsule {
            return require dirname(__DIR__) . '/config/database.php';
        }
    ),

];