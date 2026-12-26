<?php

use App\Controller\AdminController;
use App\Controller\CatalogueController;
use App\Controller\HealthController;
use App\Controller\ConnexionController;
use App\Controller\HomeController;
use App\Controller\InscriptionController;
use App\Controller\ReservationController;
use App\Controller\SalleController;
use App\Controller\UtilisateurController;
use FastRoute\RouteCollector;

return function (RouteCollector $r): void {
    $r->addRoute('GET', '/', [HomeController::class, 'index']);
    $r->addRoute('GET', '/health', [HealthController::class, 'index']);
    $r->addRoute('GET', '/catalogue', [CatalogueController::class, 'index']);

    $r->addRoute('GET', '/connexion', [ConnexionController::class, 'create']);
    $r->addRoute('POST', '/connexion', [ConnexionController::class, 'store']);
    $r->addRoute('POST', '/deconnexion', [ConnexionController::class, 'destroy']);

    $r->addRoute('GET', '/inscription', [InscriptionController::class, 'create']);
    $r->addRoute('POST', '/inscription', [InscriptionController::class, 'store']);

    $r->addRoute('GET', '/salles', [SalleController::class, 'index']);
    $r->addRoute('GET', '/salles/create', [SalleController::class, 'create']);
    $r->addRoute('POST', '/salles', [SalleController::class, 'store']);
    $r->addRoute('GET', '/salles/{id:\d+}', [SalleController::class, 'show']);
    $r->addRoute('GET', '/salles/{id:\d+}/edit', [SalleController::class, 'edit']);
    $r->addRoute('POST', '/salles/{id:\d+}/edit', [SalleController::class, 'update']);
    $r->addRoute('POST', '/salles/{id:\d+}/toggle', [SalleController::class, 'toggle']);

    $r->addRoute('GET', '/reservations', [ReservationController::class, 'index']);
    $r->addRoute('GET', '/reservations/create', [ReservationController::class, 'create']);
    $r->addRoute('POST', '/reservations', [ReservationController::class, 'store']);
    $r->addRoute('GET', '/reservations/{id:\d+}', [ReservationController::class, 'show']);
    $r->addRoute('POST', '/reservations/{id:\d+}/cancel', [ReservationController::class, 'cancel']);

    $r->addRoute('GET', '/admin', [AdminController::class, 'index']);
    $r->addRoute('GET', '/utilisateurs', [UtilisateurController::class, 'index']);
    $r->addRoute('POST', '/utilisateurs/{id:\d+}/role', [UtilisateurController::class, 'toggleRole']);
    $r->addRoute('POST', '/utilisateurs/{id:\d+}/actif', [UtilisateurController::class, 'toggleActif']);
};
