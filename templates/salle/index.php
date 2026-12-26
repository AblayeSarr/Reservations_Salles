<?php

$title = 'Salles';
$currentPage = 'salles';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$salles = $pagination->elements;
$imageService = $imageService ?? new \App\Service\ImageSalleService();

$typeLabels = [
    'cours' => 'Salle de cours',
    'informatique' => 'Salle informatique',
    'laboratoire' => 'Laboratoire',
    'amphitheatre' => 'Amphithéâtre',
    'reunion' => 'Salle de réunion',
];
$typeIcons = [
    'cours' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg>',
    'informatique' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="m8 21 1.5-4h5L16 21"/><path d="M8 21h8"/></svg>',
    'laboratoire' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M9 3h6"/><path d="M10 9V3h4v6l4.2 7.1A2 2 0 0 1 16.5 19h-9a2 2 0 0 1-1.7-2.9L10 9Z"/><path d="M8 14h8"/></svg>',
    'amphitheatre' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 10 12 4l9 6"/><path d="M5 10v8"/><path d="M19 10v8"/><path d="M9 22v-6h6v6"/><path d="M3 22h18"/></svg>',
    'reunion' => '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
];
$typeAccents = [
    'cours' => 'teal',
    'informatique' => 'indigo',
    'laboratoire' => 'amber',
    'amphitheatre' => 'rose',
    'reunion' => 'sky',
];

$activesCount = 0;
$capacitePage = 0;
foreach ($salles as $s) {
    if ($s->active) { $activesCount++; }
    $capacitePage += (int) $s->capacite;
}

ob_start();
?>

<section class="page-hero page-hero--salles">
    <div class="page-hero__bg" aria-hidden="true">
        <span class="page-hero__orb page-hero__orb--a"></span>
        <span class="page-hero__orb page-hero__orb--b"></span>
        <span class="page-hero__grid"></span>
    </div>
    <div class="page-hero__inner">
        <div class="page-hero__copy">
            <p class="eyebrow eyebrow--light">Espaces universitaires</p>
            <h1 class="page-hero__title">Des salles pensées pour <span class="page-hero__accent">chaque moment.</span></h1>
            <p class="page-hero__lead">
                Du cours magistral à la réunion d’équipe, chaque espace a son caractère. Parcourez les salles, découvrez leur capacité et trouvez celle qui vous correspond.
            </p>
        </div>
        <div class="page-hero__aside">
            <div class="page-hero__statglass">
                <div class="page-hero__statglass-item">
                    <span class="page-hero__statglass-num"><?= (int) $pagination->total ?></span>
                    <span class="page-hero__statglass-label">salle(s)</span>
                </div>
                <div class="page-hero__statglass-divider"></div>
                <div class="page-hero__statglass-item">
                    <span class="page-hero__statglass-num"><?= $activesCount ?></span>
                    <span class="page-hero__statglass-label">active(s) ici</span>
                </div>
                <div class="page-hero__statglass-divider"></div>
                <div class="page-hero__statglass-item">
                    <span class="page-hero__statglass-num"><?= $capacitePage ?></span>
                    <span class="page-hero__statglass-label">places (page)</span>
                </div>
            </div>
            <?php if ($profil['admin'] ?? false): ?>
                <a href="/salles/create" class="btn btn--primary page-hero__cta">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Ajouter une salle
                </a>
            <?php else: ?>
                <a href="/catalogue" class="btn btn--outline-light page-hero__cta">
                    Voir le catalogue
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="page-section">
    <div class="section-head section-head--row">
        <div>
            <p class="eyebrow">Collection</p>
            <h2 class="section-title">Toutes les salles</h2>
            <p class="section-lead">Chaque espace est présenté avec son type, sa capacité et son état de disponibilité.</p>
        </div>
        <div class="page-section__count-pill">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
            <span><?= (int) $pagination->total ?> espace(s)</span>
        </div>
    </div>

<?php if (empty($salles)): ?>
    <div class="empty-state empty-state--art">
        <div class="empty-state__icon">
            <svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 21h18M5 21V7l7-4 7 4v14"></path>
                <path d="M9 21v-6h6v6"></path>
            </svg>
        </div>
        <div class="empty-state__title">Aucune salle enregistrée</div>
        <div class="empty-state__description">
            Le catalogue d'espaces est encore vide. Ajoutez une première salle pour commencer.
        </div>
        <?php if ($profil['admin'] ?? false): ?>
            <a href="/salles/create" class="btn btn--primary">Ajouter une salle</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="salle-gallery">
        <?php foreach ($salles as $salle): ?>
            <?php
                $type = (string) $salle->type;
                $label = $typeLabels[$type] ?? ucfirst($type);
                $icon = $typeIcons[$type] ?? '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>';
                $accent = $typeAccents[$type] ?? 'teal';
                $photo = $imageService->resoudre($salle);
                $nbPhotos = $imageService->nombrePhotos($salle);
            ?>
            <article class="salle-card salle-card--<?= $escape($accent) ?>">
                <div class="salle-card__visual<?= $photo !== null ? ' salle-card__visual--photo' : '' ?>">
                    <?php if ($photo !== null): ?>
                        <div class="salle-card__photo" style="background-image: url('<?= $escape($photo) ?>')" aria-hidden="true"></div>
                    <?php endif; ?>
                    <?php if ($nbPhotos > 1): ?>
                        <span class="space-card__photo-count" aria-label="<?= $nbPhotos ?> photos">
                            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                            <?= $nbPhotos ?> photos
                        </span>
                    <?php endif; ?>
                    <div class="salle-card__visual-pattern" aria-hidden="true"></div>
                    <div class="salle-card__visual-top">
                        <span class="badge badge--<?= $escape($type) ?>"><?= $escape($label) ?></span>
                        <?php if ($salle->active): ?>
                            <span class="status-pill status-pill--ok">
                                <span class="status-pill__dot"></span>Active
                            </span>
                        <?php else: ?>
                            <span class="status-pill status-pill--off">
                                <span class="status-pill__dot"></span>Inactive
                            </span>
                        <?php endif; ?>
                    </div>
                    <div class="salle-card__icon"><?= $icon ?></div>
                    <div class="salle-card__building">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
                        <span><?= $escape($salle->batiment) ?></span>
                    </div>
                </div>
                <div class="salle-card__body">
                    <div class="salle-card__head">
                        <h3 class="salle-card__name">
                            <a href="/salles/<?= (int) $salle->id ?>"><?= $escape($salle->nom) ?></a>
                        </h3>
                        <span class="salle-card__id">#<?= str_pad((string) (int) $salle->id, 2, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    <div class="salle-card__meta">
                        <div class="salle-card__meta-item">
                            <span class="salle-card__meta-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            </span>
                            <div>
                                <strong><?= (int) $salle->capacite ?></strong>
                                <span>places</span>
                            </div>
                        </div>
                        <div class="salle-card__meta-item">
                            <span class="salle-card__meta-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 10h.01M15 10h.01M12 10h.01"/></svg>
                            </span>
                            <div>
                                <strong><?= $escape($salle->batiment) ?></strong>
                                <span>bâtiment</span>
                            </div>
                        </div>
                    </div>

                    <div class="salle-card__footer">
                        <a href="/salles/<?= (int) $salle->id ?>" class="btn btn--ghost btn--small">
                            Détails
                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>

                        <?php if ($profil['admin'] ?? false): ?>
                            <div class="salle-card__admin-actions">
                                <a href="/salles/<?= (int) $salle->id ?>/edit" class="icon-action" title="Modifier">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    <span class="sr-only">Modifier</span>
                                </a>
                                <form method="POST" action="/salles/<?= (int) $salle->id ?>/toggle" class="inline-form">
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                    <input type="hidden" name="redirect" value="/salles<?= $pagination->page > 1 ? '?page=' . (int) $pagination->page : '' ?>">
                                    <button type="submit" class="icon-action <?= $salle->active ? 'icon-action--danger' : 'icon-action--success' ?>" title="<?= $salle->active ? 'Désactiver' : 'Activer' ?>">
                                        <?php if ($salle->active): ?>
                                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M8 12h8"/></svg>
                                        <?php else: ?>
                                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m9 12 2 2 4-4"/></svg>
                                        <?php endif; ?>
                                        <span class="sr-only"><?= $salle->active ? 'Désactiver' : 'Activer' ?></span>
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php
    $chemin = '/salles';
    $filtres = [];
    require __DIR__ . '/../layout/pagination.php';
    ?>
<?php endif; ?>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
