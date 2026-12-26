<?php

declare(strict_types=1);

use App\Controller\AdminController;
use App\Controller\CatalogueController;
use App\Controller\HealthController;
use App\Controller\ConnexionController;
use App\Controller\HomeController;
use App\Controller\InscriptionController;
use App\Controller\ReservationController;
use App\Controller\SalleController;
use App\Controller\UtilisateurController;
use App\Middleware\AccesMiddleware;
use App\Model\Utilisateur;

// Niveau d'accès de chaque action. Une action absente est réservée aux administrateurs.
return [
    HomeController::class => [
        'index' => AccesMiddleware::PUBLIC,
    ],
    HealthController::class => [
        'index' => AccesMiddleware::PUBLIC,
    ],
    CatalogueController::class => [
        'index' => AccesMiddleware::PUBLIC,
    ],
    ConnexionController::class => [
        'create' => AccesMiddleware::PUBLIC,
        'store' => AccesMiddleware::PUBLIC,
        'destroy' => AccesMiddleware::PUBLIC,
    ],
    InscriptionController::class => [
        'create' => AccesMiddleware::PUBLIC,
        'store' => AccesMiddleware::PUBLIC,
    ],
    SalleController::class => [
        'index' => AccesMiddleware::PUBLIC,
        'show' => AccesMiddleware::PUBLIC,
        'create' => Utilisateur::ROLE_ADMINISTRATEUR,
        'store' => Utilisateur::ROLE_ADMINISTRATEUR,
        'edit' => Utilisateur::ROLE_ADMINISTRATEUR,
        'update' => Utilisateur::ROLE_ADMINISTRATEUR,
        'toggle' => Utilisateur::ROLE_ADMINISTRATEUR,
    ],
    ReservationController::class => [
        'index' => AccesMiddleware::PUBLIC,
        'show' => AccesMiddleware::PUBLIC,
        'create' => Utilisateur::ROLE_RESPONSABLE,
        'store' => Utilisateur::ROLE_RESPONSABLE,
        'cancel' => Utilisateur::ROLE_RESPONSABLE,
    ],
    AdminController::class => [
        'index' => Utilisateur::ROLE_ADMINISTRATEUR,
    ],
    UtilisateurController::class => [
        'index' => Utilisateur::ROLE_ADMINISTRATEUR,
        'toggleRole' => Utilisateur::ROLE_ADMINISTRATEUR,
        'toggleActif' => Utilisateur::ROLE_ADMINISTRATEUR,
    ],
];
