<?php

$title = $salle->nom;
$currentPage = 'salles';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$typeLabels = [
    'cours' => 'Salle de cours',
    'informatique' => 'Salle informatique',
    'laboratoire' => 'Laboratoire',
    'amphitheatre' => 'Amphithéâtre',
    'reunion' => 'Salle de réunion',
];
$typeIcons = [
    'cours' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg>',
    'informatique' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="m8 21 1.5-4h5L16 21"/><path d="M8 21h8"/></svg>',
    'laboratoire' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M9 3h6"/><path d="M10 9V3h4v6l4.2 7.1A2 2 0 0 1 16.5 19h-9a2 2 0 0 1-1.7-2.9L10 9Z"/><path d="M8 14h8"/></svg>',
    'amphitheatre' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 10 12 4l9 6"/><path d="M5 10v8"/><path d="M19 10v8"/><path d="M9 22v-6h6v6"/><path d="M3 22h18"/></svg>',
    'reunion' => '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
];
$type = (string) $salle->type;
$typeLabel = $typeLabels[$type] ?? ucfirst($type);
$typeIcon = $typeIcons[$type] ?? '<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>';
$accent = ['cours' => 'teal', 'informatique' => 'indigo', 'laboratoire' => 'amber', 'amphitheatre' => 'rose', 'reunion' => 'sky'][$type] ?? 'teal';

ob_start();
?>

<section class="detail-hero detail-hero--<?= $escape($accent) ?>">
    <div class="detail-hero__bg" aria-hidden="true">
        <span class="page-hero__orb page-hero__orb--a"></span>
        <span class="page-hero__orb page-hero__orb--b"></span>
        <span class="page-hero__grid"></span>
    </div>
    <div class="detail-hero__inner">
        <div class="detail-hero__copy">
            <a href="/salles" class="back-link back-link--light">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Retour aux salles
            </a>
            <div class="detail-hero__eyebrow">
                <span class="badge badge--<?= $escape($type) ?>"><?= $escape($typeLabel) ?></span>
                <?php if ($salle->active): ?>
                    <span class="status-pill status-pill--ok"><span class="status-pill__dot"></span>Active</span>
                <?php else: ?>
                    <span class="status-pill status-pill--off"><span class="status-pill__dot"></span>Inactive</span>
                <?php endif; ?>
            </div>
            <h1 class="detail-hero__title"><?= $escape($salle->nom) ?></h1>
            <p class="detail-hero__lead">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" style="vertical-align:-2px;"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
                <?= $escape($salle->batiment) ?>
                <span class="detail-hero__sep"></span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" style="vertical-align:-2px;"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <?= (int) $salle->capacite ?> places
            </p>
        </div>
        <div class="detail-hero__side">
            <div class="detail-hero__icon"><?= $typeIcon ?></div>
            <div class="detail-hero__actions">
                <?php if ($salle->active): ?>
                    <a href="/reservations/create?salle_id=<?= (int) $salle->id ?>" class="btn btn--primary">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                        Réserver cette salle
                    </a>
                <?php endif; ?>
                <?php if ($profil['admin'] ?? false): ?>
                    <a href="/salles/<?= (int) $salle->id ?>/edit" class="btn btn--outline-light">Modifier</a>
                    <form method="POST" action="/salles/<?= (int) $salle->id ?>/toggle" class="inline-form">
                        <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                        <input type="hidden" name="redirect" value="/salles/<?= (int) $salle->id ?>">
                        <button type="submit" class="btn btn--outline-light"><?= $salle->active ? 'Désactiver' : 'Activer' ?></button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<div class="detail-layout">
    <section class="detail-panel">
        <div class="detail-panel__header">
            <div>
                <p class="eyebrow">Informations</p>
                <h2 class="detail-panel__title">À propos de cette salle</h2>
            </div>
        </div>
        <?php $galerie = $galerie ?? (!empty($photo) ? [(object)['chemin' => $photo]] : []); ?>
        <?php if (!empty($galerie)): ?>
            <div class="salle-gallery-view" data-gallery>
                <div class="salle-gallery-view__main">
                    <img id="salleGalleryMain" src="<?= $escape(is_object($galerie[0]) ? $galerie[0]->chemin : (string) $galerie[0]) ?>" alt="Photo de <?= $escape($salle->nom) ?>">
                    <?php if (count($galerie) > 1): ?>
                        <span class="salle-gallery-view__counter"><span id="salleGalleryIndex">1</span> / <?= count($galerie) ?></span>
                    <?php endif; ?>
                </div>
                <?php if (count($galerie) > 1): ?>
                    <p class="salle-gallery-view__hint">Vue sous différents angles — cliquez sur une photo pour l'agrandir.</p>
                    <div class="salle-gallery-view__thumbs" aria-label="Autres photos de la salle">
                        <?php foreach ($galerie as $i => $img): ?>
                            <?php $src = is_object($img) ? ($img->chemin ?? '') : (string) $img; ?>
                            <?php if ($src === '') continue; ?>
                            <button type="button" class="salle-gallery-view__thumb<?= $i === 0 ? ' is-active' : '' ?>" data-src="<?= $escape($src) ?>" data-index="<?= $i + 1 ?>" aria-label="Voir la photo <?= $i + 1 ?>">
                                <img src="<?= $escape($src) ?>" alt="" loading="lazy">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg></span>
                <div><span class="info-item__label">Nom</span><strong class="info-item__value"><?= $escape($salle->nom) ?></strong></div>
            </div>
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg></span>
                <div><span class="info-item__label">Bâtiment</span><strong class="info-item__value"><?= $escape($salle->batiment) ?></strong></div>
            </div>
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
                <div><span class="info-item__label">Capacité</span><strong class="info-item__value"><?= (int) $salle->capacite ?> places</strong></div>
            </div>
            <div class="info-item">
                <span class="info-item__icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 20h20"/><path d="M5 20V8.5L12 4l7 4.5V20"/><path d="M9 20v-6h6v6"/></svg></span>
                <div><span class="info-item__label">Type</span><strong class="info-item__value"><?= $escape($typeLabel) ?></strong></div>
            </div>
        </div>
    </section>

    <section class="detail-panel">
        <div class="detail-panel__header detail-panel__header--row">
            <div>
                <p class="eyebrow">Planning</p>
                <h2 class="detail-panel__title">Réservations à venir</h2>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="/reservations?salle_id=<?= (int) $salle->id ?>" class="btn btn--ghost btn--small">Voir tout</a>
            </div>
        </div>

        <?php if (empty($reservations)): ?>
            <div class="empty-state" style="padding: 34px 20px;">
                <div class="empty-state__icon">
                    <svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                </div>
                <div class="empty-state__title">Aucune réservation à venir</div>
                <div class="empty-state__description">Cette salle est libre sur les prochains créneaux.</div>
                <?php if ($salle->active): ?>
                    <a href="/reservations/create?salle_id=<?= (int) $salle->id ?>" class="btn btn--primary btn--small">Réserver cette salle</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="upcoming-list">
                <?php foreach ($reservations as $resa): ?>
                    <a class="upcoming-item" href="/reservations/<?= (int) $resa->id ?>">
                        <div class="upcoming-item__date">
                            <span class="upcoming-item__day"><?= $escape($resa->date_debut->format('d')) ?></span>
                            <span class="upcoming-item__mon"><?= $escape($resa->date_debut->format('m/Y')) ?></span>
                        </div>
                        <div class="upcoming-item__main">
                            <strong class="upcoming-item__title"><?= $escape($resa->responsable ?? 'Créneau réservé') ?></strong>
                            <span class="upcoming-item__meta">
                                <?= $escape($resa->date_debut->format('H:i')) ?>
                                <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" style="vertical-align:-1px;"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                <?= $escape($resa->date_fin->format('H:i')) ?>
                                <span class="muted">·</span>
                                <?= $escape(mb_strimwidth($resa->motif, 0, 52, '...')) ?>
                            </span>
                        </div>
                        <span class="upcoming-item__arrow" aria-hidden="true">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m9 6 6 6-6 6"/></svg>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<script>
document.addEventListener('click', function (e) {
  const btn = e.target.closest('.salle-gallery-view__thumb');
  if (!btn) return;
  const main = document.getElementById('salleGalleryMain');
  if (main && btn.dataset.src) {
    main.src = btn.dataset.src;
    document.querySelectorAll('.salle-gallery-view__thumb.is-active').forEach(function (el) { el.classList.remove('is-active'); });
    btn.classList.add('is-active');
    const idx = document.getElementById('salleGalleryIndex');
    if (idx && btn.dataset.index) idx.textContent = btn.dataset.index;
  }
});
</script>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
