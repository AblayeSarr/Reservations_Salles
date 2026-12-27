<?php

use App\Service\CreerReservationService;

$title = 'Nouvelle réservation';
$currentPage = 'reservations';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$data = $data ?? [];
$errors = $errors ?? [];
$globalError = $globalError ?? null;

ob_start();
?>

<section class="page-hero page-hero--reservations page-hero--compact">
    <div class="page-hero__bg" aria-hidden="true">
        <span class="page-hero__orb page-hero__orb--a"></span>
        <span class="page-hero__orb page-hero__orb--b"></span>
        <span class="page-hero__grid"></span>
    </div>
    <div class="page-hero__inner">
        <div class="page-hero__copy">
            <a href="/reservations" class="back-link back-link--light">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Retour aux réservations
            </a>
            <p class="eyebrow eyebrow--light" style="text-align:center; width:100%;">Nouvelle demande</p>
            <h1 class="page-hero__title">Réserver <span class="page-hero__accent">un créneau.</span></h1>
            <p class="page-hero__lead">Choisissez une salle, précisez le motif et le créneau. Nous vérifions la disponibilité avant de confirmer.</p>
        </div>
        <div class="page-hero__aside">
            <div class="detail-hero__icon">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-5"/></svg>
            </div>
        </div>
    </div>
</section>

<div class="form-shell">
    <div class="section-head" style="margin-bottom: 24px;">
        <p class="eyebrow">Formulaire</p>
        <h2 class="section-title" style="font-size:1.6rem; color:#C9A34D;">Détails de la réservation</h2>
        <p class="section-lead" style="color:#C9A34D;">Renseignez les informations ci-dessous pour réserver une salle.</p>
    </div>

    <?php if (!empty($globalError)): ?>
        <div class="alert alert--error">
            <span class="alert__dot"></span>
            <div><strong>Impossible de créer la réservation.</strong><br><?= $escape($globalError) ?></div>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert--error">
            <span class="alert__dot"></span>
            <div><strong>Veuillez corriger les erreurs ci-dessous.</strong> <?= count($errors) ?> champ(s) contient(ent) des erreurs.</div>
        </div>
    <?php endif; ?>

    <form method="POST" action="/reservations" class="form">
        <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">

        <div class="form__group">
            <label for="salle_id">Salle <span class="required">*</span></label>
            <select id="salle_id" name="salle_id" class="<?= isset($errors['salle_id']) ? 'input--error' : '' ?>" required>
                <option value="">-- Choisir une salle --</option>
                <?php foreach ($salles as $salle): ?>
                    <option value="<?= (int) $salle->id ?>" <?= ((string) ($data['salle_id'] ?? '') === (string) $salle->id) ? 'selected' : '' ?>>
                        <?= $escape($salle->nom) ?> — <?= $escape($salle->batiment) ?> (<?= (int) $salle->capacite ?> places)
                    </option>
                <?php endforeach; ?>
            </select>
            <?php foreach ($errors['salle_id'] ?? [] as $error): ?><span class="field-error"><?= $escape($error) ?></span><?php endforeach; ?>
        </div>

        <div class="form__row">
            <div class="form__group">
                <label for="responsable">Responsable <span class="required">*</span></label>
                <input type="text" id="responsable" name="responsable" value="<?= $escape($data['responsable'] ?? '') ?>" placeholder="Ex : Awa Ndiaye" maxlength="120" class="<?= isset($errors['responsable']) ? 'input--error' : '' ?>" required>
                <?php foreach ($errors['responsable'] ?? [] as $error): ?><span class="field-error"><?= $escape($error) ?></span><?php endforeach; ?>
            </div>
            <div class="form__group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" value="<?= $escape($data['email'] ?? '') ?>" placeholder="exemple@universite.sn" maxlength="255" class="<?= isset($errors['email']) ? 'input--error' : '' ?>" required>
                <?php foreach ($errors['email'] ?? [] as $error): ?><span class="field-error"><?= $escape($error) ?></span><?php endforeach; ?>
            </div>
        </div>

        <div class="form__group">
            <label for="motif">Motif <span class="required">*</span></label>
            <textarea id="motif" name="motif" rows="3" minlength="5" maxlength="255" placeholder="Décrivez la raison de la réservation" class="<?= isset($errors['motif']) ? 'input--error' : '' ?>" required><?= $escape($data['motif'] ?? '') ?></textarea>
            <?php foreach ($errors['motif'] ?? [] as $error): ?><span class="field-error"><?= $escape($error) ?></span><?php endforeach; ?>
        </div>

        <div class="form__row">
            <div class="form__group">
                <label for="date_debut">Date de début <span class="required">*</span></label>
                <input type="datetime-local" id="date_debut" name="date_debut" value="<?= $escape($data['date_debut'] ?? '') ?>" class="<?= isset($errors['date_debut']) ? 'input--error' : '' ?>" required>
                <?php foreach ($errors['date_debut'] ?? [] as $error): ?><span class="field-error"><?= $escape($error) ?></span><?php endforeach; ?>
            </div>
            <div class="form__group">
                <label for="date_fin">Date de fin <span class="required">*</span></label>
                <input type="datetime-local" id="date_fin" name="date_fin" value="<?= $escape($data['date_fin'] ?? '') ?>" class="<?= isset($errors['date_fin']) ? 'input--error' : '' ?>" required>
                <?php foreach ($errors['date_fin'] ?? [] as $error): ?><span class="field-error"><?= $escape($error) ?></span><?php endforeach; ?>
            </div>
        </div>

        <div class="alert alert--warning" style="margin-top: 0.5rem;">
            <span class="alert__dot"></span>
            <div><strong>Rappel :</strong> les salles sont ouvertes de <strong><?= CreerReservationService::HEURE_OUVERTURE ?> h à <?= CreerReservationService::HEURE_FERMETURE ?> h</strong>. Une réservation dure de <strong><?= CreerReservationService::DUREE_MIN_MINUTES ?> minutes à <?= CreerReservationService::DUREE_MAX_HEURES ?> heures</strong>. La salle doit être disponible sur le créneau demandé.</div>
        </div>

        <div class="form__actions">
            <a href="/reservations" class="btn btn--ghost">Annuler</a>
            <button type="submit" class="btn btn--primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                Créer la réservation
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
