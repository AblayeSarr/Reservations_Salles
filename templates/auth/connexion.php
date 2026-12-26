<?php

$title = 'Connexion';
$currentPage = 'connexion';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$email = $email ?? '';
$errors = $errors ?? [];
$globalError = $globalError ?? null;

ob_start();
?>

<section class="auth-page">
    <div class="auth-shell">
        <div class="auth-aside">
            <div>
                <a href="/" class="auth-aside__brand">
                    <span class="auth-aside__brand-mark">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6M9 10h.01M15 10h.01M12 10h.01"/>
                        </svg>
                    </span>
                    <span>ReservationSalles</span>
                </a>

                <p class="auth-aside__eyebrow">Connexion</p>
                <h1 class="auth-aside__title">Bon retour. Retrouvez vos réservations en un clin d’œil.</h1>
                <p class="auth-aside__text">
                    Connectez-vous pour accéder à votre espace, réserver une salle disponible et suivre l’état de vos demandes depuis un seul endroit.
                </p>

                <div class="auth-aside__list">
                    <div class="auth-aside__item">
                        <span class="auth-aside__item-icon">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        </span>
                        <div>
                            <strong>Réservez en quelques clics</strong>
                            <span>Accédez au catalogue des salles et choisissez le créneau qui vous convient.</span>
                        </div>
                    </div>
                    <div class="auth-aside__item">
                        <span class="auth-aside__item-icon">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 8v5l3 3"/><circle cx="12" cy="12" r="9"/></svg>
                        </span>
                        <div>
                            <strong>Suivez vos réservations</strong>
                            <span>Consultez vos réservations à venir et l’historique depuis “Mes réservations”.</span>
                        </div>
                    </div>
                    <div class="auth-aside__item">
                        <span class="auth-aside__item-icon">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3Z"/><path d="m9 12 2 2 4-5"/></svg>
                        </span>
                        <div>
                            <strong>Accès sécurisé</strong>
                            <span>Votre espace personnel protège vos informations et vos actions de réservation.</span>
                        </div>
                    </div>
                </div>
            </div>

            <p class="auth-aside__foot">Pas encore de compte ? <a href="/inscription">Inscrivez-vous</a> pour pouvoir réserver une salle.</p>
        </div>

        <div class="auth-form-wrap">
            <div class="auth-form">
                <p class="auth-form__eyebrow">Espace client</p>
                <h2 class="auth-form__title">Se connecter</h2>
                <p class="auth-form__subtitle">Entrez vos identifiants pour accéder à votre compte et gérer vos réservations.</p>

                <?php if ($globalError !== null): ?>
                    <div class="alert alert--error"><span class="alert__dot"></span><div><?= $escape($globalError) ?></div></div>
                <?php endif; ?>

                <form method="POST" action="/connexion" class="form">
                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">

                    <div class="form__group">
                        <label for="email">Adresse email <span class="required">*</span></label>
                        <div class="input-icon <?= isset($errors['email']) ? 'input-icon--error' : '' ?>">
                            <span class="input-icon__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16v12H4z"/><path d="m22 7-9.4 6.5a1 1 0 0 1-1.2 0L2 7"/></svg>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="<?= $escape($email) ?>"
                                placeholder="vous@universite.sn"
                                autocomplete="username"
                                class="<?= isset($errors['email']) ? 'input--error' : '' ?>"
                                required
                            >
                        </div>
                        <?php foreach ($errors['email'] ?? [] as $error): ?>
                            <span class="field-error"><?= $escape($error) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="form__group">
                        <label for="mot_de_passe">Mot de passe <span class="required">*</span></label>
                        <div class="input-icon input-icon--password <?= isset($errors['mot_de_passe']) ? 'input-icon--error' : '' ?>">
                            <span class="input-icon__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="5" y="10" width="14" height="10" rx="2"/><path d="M8 10V7a4 4 0 1 1 8 0v3"/></svg>
                            </span>
                            <input
                                type="password"
                                id="mot_de_passe"
                                name="mot_de_passe"
                                placeholder="Votre mot de passe"
                                autocomplete="current-password"
                                class="<?= isset($errors['mot_de_passe']) ? 'input--error' : '' ?>"
                                required
                            >
                            <button type="button" class="password-toggle" data-password-toggle="mot_de_passe" aria-label="Afficher le mot de passe" aria-pressed="false">
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.7"/></svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 3l18 18"/><path d="M10.6 10.7a2 2 0 0 0 2.8 2.8"/><path d="M9.5 5.1A11.4 11.4 0 0 1 12 4.9c6.5 0 10 7.1 10 7.1a15.6 15.6 0 0 1-3.8 4.7M6.2 6.3C2.8 8.2 1 12 1 12s3.5 7.1 10 7.1c1.8 0 3.4-.5 4.8-1.1"/></svg>
                            </button>
                        </div>
                        <?php foreach ($errors['mot_de_passe'] ?? [] as $error): ?>
                            <span class="field-error"><?= $escape($error) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="form__actions">
                        <button type="submit" class="btn btn--primary" style="width:100%; justify-content:center;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                            <span>Se connecter</span>
                        </button>
                    </div>
                </form>

                <p class="auth-form__note"><strong>Besoin d’un compte ?</strong> L’inscription est nécessaire pour réserver une salle. Elle ne prend qu’une minute.</p>
                <p class="auth-form__alt">Pas encore de compte ? <a href="/inscription">Créer un compte</a></p>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
