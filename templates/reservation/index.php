<?php

$title = 'Réservations';
$currentPage = 'reservations';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$reservations = $pagination->elements;

$totalConfirmees = 0;
$totalAnnulees = 0;
foreach ($reservations as $r) {
    if ($r->statut === 'confirmée') { $totalConfirmees++; } else { $totalAnnulees++; }
}

ob_start();
?>

<section class="page-hero page-hero--reservations">
    <div class="page-hero__bg" aria-hidden="true">
        <span class="page-hero__orb page-hero__orb--a"></span>
        <span class="page-hero__orb page-hero__orb--b"></span>
        <span class="page-hero__grid"></span>
    </div>
    <div class="page-hero__inner">
        <div class="page-hero__copy">
            <p class="eyebrow eyebrow--light"><?= !empty($mesReservations) ? 'Mon espace' : 'Planning' ?></p>
            <h1 class="page-hero__title">
                <?= !empty($mesReservations) ? 'Vos réservations, <span class="page-hero__accent">sous contrôle.</span>' : 'Chaque créneau, <span class="page-hero__accent">à sa place.</span>' ?>
            </h1>
            <p class="page-hero__lead">
                <?= !empty($mesReservations)
                    ? 'Retrouvez toutes vos réservations, suivez leur statut et gérez vos créneaux en toute simplicité.'
                    : 'Visualisez les réservations de salles, filtrez par espace et gardez une vue claire sur l’occupation.' ?>
            </p>
        </div>
        <div class="page-hero__aside">
            <div class="page-hero__statglass">
                <div class="page-hero__statglass-item">
                    <span class="page-hero__statglass-num"><?= (int) $pagination->total ?></span>
                    <span class="page-hero__statglass-label">total</span>
                </div>
                <div class="page-hero__statglass-divider"></div>
                <div class="page-hero__statglass-item">
                    <span class="page-hero__statglass-num"><?= $totalConfirmees ?></span>
                    <span class="page-hero__statglass-label">confirmée(s)</span>
                </div>
                <div class="page-hero__statglass-divider"></div>
                <div class="page-hero__statglass-item">
                    <span class="page-hero__statglass-num"><?= $totalAnnulees ?></span>
                    <span class="page-hero__statglass-label">annulée(s)</span>
                </div>
            </div>
            <a href="/reservations/create" class="btn btn--primary page-hero__cta">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Nouvelle réservation
            </a>
        </div>
    </div>
</section>

<section class="page-section">
    <div class="section-head section-head--row">
        <div>
            <p class="eyebrow"><?= !empty($mesReservations) ? 'Historique personnel' : 'Vue d’ensemble' ?></p>
            <h2 class="section-title"><?= !empty($mesReservations) ? 'Mes réservations' : 'Toutes les réservations' ?></h2>
            <p class="section-lead">
                <?= (int) $pagination->total ?> réservation(s) trouvée(s)<?= !empty($mesReservations) ? ' pour votre compte.' : '.' ?>
            </p>
        </div>
    </div>

    <form method="GET" action="/reservations" class="filter-panel">
        <div class="filter-panel__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
        </div>
        <div class="filter-panel__field">
            <label class="catalogue-filters__label" for="salle_id">Filtrer par salle</label>
            <select name="salle_id" id="salle_id">
                <option value="">Toutes les salles</option>
                <?php foreach ($salles as $salle): ?>
                    <option value="<?= (int) $salle->id ?>" <?= ($salleFilter !== null && (int) $salleFilter->id === (int) $salle->id) ? 'selected' : '' ?>>
                        <?= $escape($salle->nom) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-panel__actions">
            <button type="submit" class="btn btn--primary btn--small">Appliquer</button>
            <?php if ($salleFilter !== null): ?>
                <a href="/reservations" class="btn btn--ghost btn--small">Effacer</a>
            <?php endif; ?>
        </div>
        <?php if ($salleFilter !== null): ?>
            <div class="filter-panel__active">
                <span class="filter-tag">
                    <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
                    <?= $escape($salleFilter->nom) ?>
                </span>
            </div>
        <?php endif; ?>
    </form>

<?php if (empty($reservations)): ?>
    <div class="empty-state empty-state--art">
        <div class="empty-state__icon">
            <svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
            </svg>
        </div>
        <div class="empty-state__title">Aucune réservation</div>
        <div class="empty-state__description">
            <?php if ($salleFilter !== null): ?>
                Aucune réservation trouvée pour cette salle. Essayez un autre filtre.
            <?php elseif (!empty($mesReservations)): ?>
                Vous n’avez pas encore de réservation. Trouvez une salle et réservez votre créneau.
            <?php else: ?>
                Aucune réservation pour le moment. Créez la première réservation.
            <?php endif; ?>
        </div>
        <a href="/reservations/create" class="btn btn--primary">Créer une réservation</a>
    </div>
<?php else: ?>
    <div class="resa-list">
        <?php foreach ($reservations as $reservation): ?>
            <?php
                $isCancelled = $reservation->statut === 'annulée';
                $jour = $reservation->date_debut->format('d');
                $mois = $reservation->date_debut->format('m/Y');
                $peutAnnuler = $profil !== null
                    && $reservation->statut === 'confirmée'
                    && (
                        !empty($profil['admin'])
                        || ($reservation->utilisateur_id !== null && (int) $reservation->utilisateur_id === (int) $profil['id'])
                        || ($reservation->utilisateur_id === null && mb_strtolower((string) $reservation->email) === mb_strtolower((string) $profil['email']))
                    );
            ?>
            <article class="resa-card <?= $isCancelled ? 'resa-card--cancelled' : '' ?>">
                <div class="resa-card__date">
                    <span class="resa-card__day"><?= $escape($jour) ?></span>
                    <span class="resa-card__month"><?= $escape($mois) ?></span>
                    <span class="resa-card__time">
                        <?= $escape($reservation->date_debut->format('H:i')) ?>
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        <?= $escape($reservation->date_fin->format('H:i')) ?>
                    </span>
                </div>

                <div class="resa-card__body">
                    <div class="resa-card__top">
                        <div>
                            <div class="resa-card__room">
                                <span class="resa-card__room-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
                                </span>
                                <?php if ($reservation->salle !== null): ?>
                                    <a href="/salles/<?= (int) $reservation->salle->id ?>" class="resa-card__room-name"><?= $escape($reservation->salle->nom) ?></a>
                                    <span class="resa-card__room-meta"><?= $escape($reservation->salle->batiment) ?></span>
                                <?php else: ?>
                                    <span class="resa-card__room-name muted">Salle inconnue</span>
                                <?php endif; ?>
                            </div>
                            <a href="/reservations/<?= (int) $reservation->id ?>" class="resa-card__title">
                                <?= $escape(mb_strimwidth($reservation->motif, 0, 70, '...')) ?>
                            </a>
                        </div>
                        <div class="resa-card__status">
                            <?php if ($reservation->statut === 'confirmée'): ?>
                                <span class="status-pill status-pill--ok"><span class="status-pill__dot"></span>Confirmée</span>
                            <?php else: ?>
                                <span class="status-pill status-pill--off"><span class="status-pill__dot"></span>Annulée</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($reservation->responsable !== null): ?>
                    <div class="resa-card__details">
                        <span class="resa-card__detail">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            <span><?= $escape($reservation->responsable) ?></span>
                        </span>
                        <span class="resa-card__detail">
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 6h16v12H4z"/><path d="m22 7-9.4 6.5a1 1 0 0 1-1.2 0L2 7"/></svg>
                            <span><?= $escape($reservation->email) ?></span>
                        </span>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="resa-card__actions">
                    <a href="/reservations/<?= (int) $reservation->id ?>" class="icon-action" title="Voir le détail">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6-10-6-10-6Z"/><circle cx="12" cy="12" r="2.7"/></svg>
                        <span class="sr-only">Voir</span>
                    </a>
                    <?php if ($peutAnnuler): ?>
                        <form method="POST" action="/reservations/<?= (int) $reservation->id ?>/cancel" class="inline-form" onsubmit="return confirm('Êtes-vous sûr de vouloir annuler cette réservation ?');">
                            <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                            <button type="submit" class="icon-action icon-action--danger" title="Annuler la réservation">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/></svg>
                                <span class="sr-only">Annuler</span>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php
    $chemin = '/reservations';
    $filtres = $salleFilter === null ? [] : ['salle_id' => (int) $salleFilter->id];
    require __DIR__ . '/../layout/pagination.php';
    ?>
<?php endif; ?>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
