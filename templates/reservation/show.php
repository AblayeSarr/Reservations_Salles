<?php

$title = 'Réservation #' . $reservation->id;
$currentPage = 'reservations';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$peutAnnuler = $profil !== null
    && $reservation->statut === 'confirmée'
    && (
        !empty($profil['admin'])
        || ($reservation->utilisateur_id !== null && (int) $reservation->utilisateur_id === (int) $profil['id'])
        || ($reservation->utilisateur_id === null && mb_strtolower((string) $reservation->email) === mb_strtolower((string) $profil['email']))
    );
$isCancelled = $reservation->statut === 'annulée';
$diff = $reservation->date_debut->diff($reservation->date_fin);
$heures = ($diff->days * 24) + $diff->h;
$minutes = $diff->i;

ob_start();
?>

<section class="detail-hero detail-hero--slate <?= $isCancelled ? 'detail-hero--muted' : '' ?>">
    <div class="detail-hero__bg" aria-hidden="true">
        <span class="page-hero__orb page-hero__orb--a"></span>
        <span class="page-hero__orb page-hero__orb--b"></span>
        <span class="page-hero__grid"></span>
    </div>
    <div class="detail-hero__inner">
        <div class="detail-hero__copy">
            <a href="/reservations" class="back-link back-link--light">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Retour aux réservations
            </a>
            <div class="detail-hero__eyebrow">
                <?php if ($reservation->statut === 'confirmée'): ?>
                    <span class="status-pill status-pill--ok"><span class="status-pill__dot"></span>Confirmée</span>
                <?php else: ?>
                    <span class="status-pill status-pill--off"><span class="status-pill__dot"></span>Annulée</span>
                <?php endif; ?>
                <span class="detail-hero__ref">Réservation #<?= (int) $reservation->id ?></span>
            </div>
            <h1 class="detail-hero__title"><?= $escape(mb_strimwidth($reservation->motif, 0, 70, '...')) ?></h1>
            <p class="detail-hero__lead">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" style="vertical-align:-2px;"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                <?= $escape($reservation->date_debut->format('d/m/Y')) ?> · <?= $escape($reservation->date_debut->format('H:i')) ?>
                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" style="vertical-align:-2px;"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                <?= $escape($reservation->date_fin->format('H:i')) ?>
                <span class="detail-hero__sep"></span>
                Durée <?= $heures ?>h<?= sprintf('%02d', $minutes) ?>
            </p>
        </div>
        <div class="detail-hero__side">
            <div class="detail-hero__icon">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-5"/></svg>
            </div>
            <div class="detail-hero__actions">
                <?php if ($peutAnnuler): ?>
                    <form method="POST" action="/reservations/<?= (int) $reservation->id ?>/cancel" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');" class="inline-form">
                        <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                        <button type="submit" class="btn btn--danger">Annuler la réservation</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="detail-layout detail-layout--single">
    <section class="detail-panel">
        <div class="detail-panel__header">
            <div>
                <p class="eyebrow">Détails</p>
                <h2 class="detail-panel__title">Informations de la réservation</h2>
            </div>
        </div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg></span>
                <div>
                    <span class="info-item__label">Salle</span>
                    <strong class="info-item__value">
                        <?php if ($reservation->salle !== null): ?>
                            <a href="/salles/<?= (int) $reservation->salle->id ?>" class="link-inline"><?= $escape($reservation->salle->nom) ?></a>
                            <span class="muted">· <?= $escape($reservation->salle->batiment) ?></span>
                        <?php else: ?>
                            Salle inconnue
                        <?php endif; ?>
                    </strong>
                </div>
            </div>
            <?php if ($reservation->responsable !== null): ?>
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
                <div><span class="info-item__label">Responsable</span><strong class="info-item__value"><?= $escape($reservation->responsable) ?></strong></div>
            </div>
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16v12H4z"/><path d="m22 7-9.4 6.5a1 1 0 0 1-1.2 0L2 7"/></svg></span>
                <div><span class="info-item__label">Email</span><strong class="info-item__value"><a href="mailto:<?= $escape($reservation->email) ?>" class="link-inline"><?= $escape($reservation->email) ?></a></strong></div>
            </div>
            <?php endif; ?>
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></span>
                <div><span class="info-item__label">Durée</span><strong class="info-item__value"><?= $heures ?>h<?= sprintf('%02d', $minutes) ?></strong></div>
            </div>
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2v4M16 2v4M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg></span>
                <div><span class="info-item__label">Début</span><strong class="info-item__value"><?= $escape($reservation->date_debut->format('d/m/Y')) ?> à <?= $escape($reservation->date_debut->format('H:i')) ?></strong></div>
            </div>
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2v4M16 2v4M3 10h18"/><rect x="3" y="4" width="18" height="18" rx="2"/></svg></span>
                <div><span class="info-item__label">Fin</span><strong class="info-item__value"><?= $escape($reservation->date_fin->format('d/m/Y')) ?> à <?= $escape($reservation->date_fin->format('H:i')) ?></strong></div>
            </div>
        </div>
        <div class="detail-note">
            <span class="detail-note__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg></span>
            <div>
                <span class="detail-note__label">Motif</span>
                <p class="detail-note__text"><?= nl2br($escape($reservation->motif)) ?></p>
            </div>
        </div>
    </section>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
