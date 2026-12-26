<?php

$title = 'Inscription';
$currentPage = 'inscription';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$data = $data ?? ['nom' => '', 'email' => ''];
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

                <p class="auth-aside__eyebrow">Espace client</p>
                <h1 class="auth-aside__title">Créez votre compte pour réserver une salle.</h1>
                <p class="auth-aside__text">
                    L'inscription vous permet de réserver un créneau, de suivre vos demandes et d'annuler vos propres réservations en toute simplicité.
                </p>

                <div class="auth-aside__list">
                    <div class="auth-aside__item">
                        <span class="auth-aside__item-icon">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        </span>
                        <div>
                            <strong>Réservation rapide</strong>
                            <span>Choisissez une salle, une date et un motif en quelques étapes.</span>
                        </div>
                    </div>
                    <div class="auth-aside__item">
                        <span class="auth-aside__item-icon">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 11l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                        </span>
                        <div>
                            <strong>Sans conflit d'horaire</strong>
                            <span>Le système vérifie automatiquement la disponibilité de la salle.</span>
                        </div>
                    </div>
                    <div class="auth-aside__item">
                        <span class="auth-aside__item-icon">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <div>
                            <strong>Espace personnel</strong>
                            <span>Retrouvez vos réservations et gérez-les depuis votre compte.</span>
                        </div>
                    </div>
                </div>
            </div>

            <p class="auth-aside__foot">Vous avez déjà un compte ? <a href="/connexion">Connectez-vous</a>.</p>
        </div>

        <div class="auth-form-wrap">
            <div class="auth-form">
                <p class="auth-form__eyebrow">Inscription</p>
                <h2 class="auth-form__title">Créer un compte</h2>
                <p class="auth-form__subtitle">Renseignez vos informations pour accéder à la réservation des salles.</p>

                <?php if ($globalError !== null): ?>
                    <div class="alert alert--error"><span class="alert__dot"></span><div><?= $escape($globalError) ?></div></div>
                <?php endif; ?>

                <form method="POST" action="/inscription" class="form">
                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">

                    <div class="form__group">
                        <label for="nom">Nom complet <span class="required">*</span></label>
                        <div class="input-icon <?= isset($errors['nom']) ? 'input-icon--error' : '' ?>">
                            <span class="input-icon__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input
                                type="text"
                                id="nom"
                                name="nom"
                                value="<?= $escape($data['nom'] ?? '') ?>"
                                placeholder="Ex : Awa Ndiaye"
                                autocomplete="name"
                                class="<?= isset($errors['nom']) ? 'input--error' : '' ?>"
                                required
                            >
                        </div>
                        <?php foreach ($errors['nom'] ?? [] as $error): ?>
                            <span class="field-error"><?= $escape($error) ?></span>
                        <?php endforeach; ?>
                    </div>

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
                                value="<?= $escape($data['email'] ?? '') ?>"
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
                                placeholder="Au moins 8 caractères"
                                autocomplete="new-password"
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

                    <div class="form__group">
                        <label for="mot_de_passe_confirmation">Confirmer le mot de passe <span class="required">*</span></label>
                        <div class="input-icon input-icon--password <?= isset($errors['mot_de_passe_confirmation']) ? 'input-icon--error' : '' ?>">
                            <span class="input-icon__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l2 2 4-4"/><path d="M20 12a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                            </span>
                            <input
                                type="password"
                                id="mot_de_passe_confirmation"
                                name="mot_de_passe_confirmation"
                                placeholder="Répétez le mot de passe"
                                autocomplete="new-password"
                                class="<?= isset($errors['mot_de_passe_confirmation']) ? 'input--error' : '' ?>"
                                required
                            >
                            <button type="button" class="password-toggle" data-password-toggle="mot_de_passe_confirmation" aria-label="Afficher le mot de passe" aria-pressed="false">
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.7"/></svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 3l18 18"/><path d="M10.6 10.7a2 2 0 0 0 2.8 2.8"/><path d="M9.5 5.1A11.4 11.4 0 0 1 12 4.9c6.5 0 10 7.1 10 7.1a15.6 15.6 0 0 1-3.8 4.7M6.2 6.3C2.8 8.2 1 12 1 12s3.5 7.1 10 7.1c1.8 0 3.4-.5 4.8-1.1"/></svg>
                            </button>
                        </div>
                        <?php foreach ($errors['mot_de_passe_confirmation'] ?? [] as $error): ?>
                            <span class="field-error"><?= $escape($error) ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="form__actions">
                        <button type="submit" class="btn btn--primary" style="width:100%; justify-content:center;">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6"/><path d="M23 11h-6"/></svg>
                            <span>Créer mon compte</span>
                        </button>
                    </div>
                </form>

                <p class="auth-form__note"><strong>Bon à savoir :</strong> votre compte permet de réserver et de suivre vos réservations. La gestion des salles est réservée aux administrateurs.</p>
                <p class="auth-form__alt">Déjà un compte ? <a href="/connexion">Se connecter</a></p>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
