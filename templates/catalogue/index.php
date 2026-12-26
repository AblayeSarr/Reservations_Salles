<?php
$title = 'Catalogue des salles';
$currentPage = 'catalogue';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$elements = $pagination->elements ?? [];
$filtres = $filtres ?? ['q' => '', 'type' => '', 'batiment' => '', 'capacite_min' => null];
$types = $types ?? [];
$batiments = $batiments ?? [];
$totalActives = $totalActives ?? 0;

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
$typeDescriptions = [
    'cours' => 'Idéale pour les enseignements, TD et présentations.',
    'informatique' => 'Postes et environnement adaptés aux travaux numériques.',
    'laboratoire' => 'Espace pensé pour la pratique et l’expérimentation.',
    'amphitheatre' => 'Grand volume pour conférences, cours magistraux et événements.',
    'reunion' => 'Cadre calme pour réunions, soutenances et ateliers.',
];
$imageService = $imageService ?? new \App\Service\ImageSalleService();

$hasFilters = ($filtres['q'] ?? '') !== '' || ($filtres['type'] ?? '') !== '' || ($filtres['batiment'] ?? '') !== '' || !empty($filtres['capacite_min']);

ob_start();
?>

<section class="catalogue-hero">
    <div class="catalogue-hero__bg" aria-hidden="true">
        <span class="catalogue-orb catalogue-orb--a"></span>
        <span class="catalogue-orb catalogue-orb--b"></span>
        <span class="catalogue-gridlines"></span>
    </div>
    <div class="catalogue-hero__inner">
        <div class="catalogue-hero__copy">
            <p class="eyebrow eyebrow--light">Le catalogue</p>
            <h1 class="catalogue-hero__title">Trouvez l’espace <span class="catalogue-hero__accent">qui donne vie</span> à vos idées.</h1>
            <p class="catalogue-hero__lead">
                Amphithéâtres, labs, salles de cours ou de réunion : explorez les espaces disponibles
                et réservez le cadre parfait pour enseigner, créer, collaborer.
            </p>
            <div class="catalogue-hero__actions">
                <a href="#explorer" class="btn btn--primary">Explorer les salles</a>
                <?php if (empty($profil)): ?>
                    <a href="/inscription" class="btn btn--outline-light">Créer un compte pour réserver</a>
                <?php else: ?>
                    <a href="/reservations/create" class="btn btn--outline-light">Nouvelle réservation</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="catalogue-hero__mosaic" aria-hidden="true">
            <div class="mosaic-card mosaic-card--a">
                <span class="mosaic-card__icon"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 10 12 4l9 6"/><path d="M5 10v8"/><path d="M19 10v8"/><path d="M9 22v-6h6v6"/><path d="M3 22h18"/></svg></span>
                <span class="mosaic-card__label">Amphithéâtre</span>
                <strong>Jusqu’à 250 places</strong>
            </div>
            <div class="mosaic-card mosaic-card--b">
                <span class="mosaic-card__icon"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="m8 21 1.5-4h5L16 21"/><path d="M8 21h8"/></svg></span>
                <span class="mosaic-card__label">Informatique</span>
                <strong>Prêt pour les TP</strong>
            </div>
            <div class="mosaic-card mosaic-card--c">
                <span class="mosaic-card__icon"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M9 3h6"/><path d="M10 9V3h4v6l4.2 7.1A2 2 0 0 1 16.5 19h-9a2 2 0 0 1-1.7-2.9L10 9Z"/><path d="M8 14h8"/></svg></span>
                <span class="mosaic-card__label">Laboratoire</span>
                <strong>Expérimenter</strong>
            </div>
            <div class="mosaic-card mosaic-card--stat">
                <span class="mosaic-card__big"><?= (int) $totalActives ?></span>
                <span class="mosaic-card__label">salles actives</span>
            </div>
        </div>
    </div>
</section>

<section class="catalogue-explorer" id="explorer">
    <div class="section-head section-head--row">
        <div>
            <p class="eyebrow">Explorer</p>
            <h2 class="section-title">Le bon espace, en un coup d’œil</h2>
            <p class="section-lead">Filtrez par type, bâtiment ou capacité pour trouver la salle qui vous correspond.</p>
        </div>
        <div class="catalogue-count">
            <span class="catalogue-count__num"><?= (int) $pagination->total ?></span>
            <span class="catalogue-count__label">salle(s) trouvée(s)</span>
        </div>
    </div>

    <form method="GET" action="/catalogue" class="catalogue-filters">
        <div class="catalogue-filters__search">
            <label class="catalogue-filters__label" for="q">Recherche</label>
            <div class="input-icon">
                <span class="input-icon__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                </span>
                <input type="text" id="q" name="q" value="<?= $escape($filtres['q'] ?? '') ?>" placeholder="Nom, bâtiment, type…">
            </div>
        </div>

        <div class="catalogue-filters__field">
            <label class="catalogue-filters__label" for="type">Type</label>
            <select name="type" id="type">
                <option value="">Tous les types</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= $escape($t) ?>" <?= ($filtres['type'] ?? '') === $t ? 'selected' : '' ?>><?= $escape($typeLabels[$t] ?? ucfirst($t)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="catalogue-filters__field">
            <label class="catalogue-filters__label" for="batiment">Bâtiment</label>
            <select name="batiment" id="batiment">
                <option value="">Tous les bâtiments</option>
                <?php foreach ($batiments as $b): ?>
                    <option value="<?= $escape($b) ?>" <?= ($filtres['batiment'] ?? '') === $b ? 'selected' : '' ?>><?= $escape($b) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="catalogue-filters__field catalogue-filters__field--small">
            <label class="catalogue-filters__label" for="capacite_min">Capacité min.</label>
            <input type="number" id="capacite_min" name="capacite_min" min="1" value="<?= $escape((string) ($filtres['capacite_min'] ?? '')) ?>" placeholder="Ex : 30">
        </div>

        <div class="catalogue-filters__actions">
            <button type="submit" class="btn btn--primary">Filtrer</button>
            <?php if ($hasFilters): ?>
                <a href="/catalogue#explorer" class="btn btn--ghost">Réinitialiser</a>
            <?php endif; ?>
        </div>
    </form>

    <?php if (!empty($types)): ?>
        <div class="catalogue-chips" aria-label="Raccourcis par type">
            <a class="catalogue-chip <?= ($filtres['type'] ?? '') === '' ? 'is-active' : '' ?>" href="/catalogue?<?= $escape(http_build_query(array_filter(['q' => $filtres['q'] ?? '', 'batiment' => $filtres['batiment'] ?? '', 'capacite_min' => $filtres['capacite_min'] ?? null], static fn($v) => $v !== '' && $v !== null))) ?>#explorer">
                <span class="catalogue-chip__icon"><svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 3 9.5 8.5 4 11l5.5 2.5L12 19l2.5-5.5L20 11l-5.5-2.5L12 3Z"/><path d="M19 15v4M17 17h4"/></svg></span> Tous
            </a>
            <?php foreach ($types as $t): ?>
                <?php
                    $chipFilters = array_filter([
                        'q' => $filtres['q'] ?? '',
                        'type' => $t,
                        'batiment' => $filtres['batiment'] ?? '',
                        'capacite_min' => $filtres['capacite_min'] ?? null,
                    ], static fn($v) => $v !== '' && $v !== null);
                ?>
                <a class="catalogue-chip <?= ($filtres['type'] ?? '') === $t ? 'is-active' : '' ?>" href="/catalogue?<?= $escape(http_build_query($chipFilters)) ?>#explorer">
                    <span class="catalogue-chip__icon"><?= $typeIcons[$t] ?? '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>' ?></span>
                    <?= $escape($typeLabels[$t] ?? ucfirst($t)) ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($elements)): ?>
        <div class="empty-state catalogue-empty">
            <div class="empty-state__icon"><svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m16 8-2 6-6 2 2-6 6-2Z"/></svg></div>
            <div class="empty-state__title">Aucune salle ne correspond</div>
            <div class="empty-state__description">
                <?= $hasFilters ? 'Essayez d’élargir vos filtres pour découvrir d’autres espaces.' : 'Le catalogue sera bientôt rempli. Revenez un peu plus tard.' ?>
            </div>
            <?php if ($hasFilters): ?>
                <a href="/catalogue#explorer" class="btn btn--primary">Voir toutes les salles</a>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="catalogue-showcase">
            <?php foreach ($elements as $index => $salle): ?>
                <?php
                    $type = (string) $salle->type;
                    $label = $typeLabels[$type] ?? ucfirst($type);
                    $icon = $typeIcons[$type] ?? '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>';
                    $desc = $typeDescriptions[$type] ?? 'Un espace disponible pour vos activités.';
                    $accent = ['cours' => 'teal', 'informatique' => 'indigo', 'laboratoire' => 'amber', 'amphitheatre' => 'rose', 'reunion' => 'sky'][$type] ?? 'teal';
                    $photo = $imageService->resoudre($salle);
                    $nbPhotos = $imageService->nombrePhotos($salle);
                ?>
                <article class="space-card space-card--<?= $escape($accent) ?>">
                    <div class="space-card__visual<?= $photo !== null ? ' space-card__visual--photo' : '' ?>">
                        <?php if ($photo !== null): ?>
                            <div class="space-card__photo" style="background-image: url('<?= $escape($photo) ?>')" aria-hidden="true"></div>
                        <?php endif; ?>
                        <?php if ($nbPhotos > 1): ?>
                            <span class="space-card__photo-count" aria-label="<?= $nbPhotos ?> photos">
                                <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                                <?= $nbPhotos ?> photos
                            </span>
                        <?php endif; ?>
                        <div class="space-card__visual-pattern" aria-hidden="true"></div>
                        <div class="space-card__visual-top">
                            <span class="badge badge--<?= $escape($type) ?>"><?= $escape($label) ?></span>
                            <span class="space-card__number">#<?= str_pad((string) ((int) $salle->id), 2, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        <div class="space-card__visual-icon"><?= $icon ?></div>
                        <div class="space-card__visual-building">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
                            <span><?= $escape($salle->batiment) ?></span>
                        </div>
                    </div>
                    <div class="space-card__body">
                        <h3 class="space-card__name"><?= $escape($salle->nom) ?></h3>
                        <p class="space-card__desc"><?= $escape($desc) ?></p>
                        <div class="space-card__meta">
                            <span class="space-card__meta-item">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                <strong><?= (int) $salle->capacite ?></strong> places
                            </span>
                            <span class="status status--active"><span class="status__dot"></span>Disponible</span>
                        </div>
                        <div class="space-card__footer">
                            <a href="/salles/<?= (int) $salle->id ?>" class="btn btn--ghost btn--small">Voir les détails</a>
                            <a href="/reservations/create?salle_id=<?= (int) $salle->id ?>" class="btn btn--primary btn--small">
                                Réserver
                                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php
        $chemin = '/catalogue';
        $filtres = array_filter([
            'q' => $filtres['q'] ?? '',
            'type' => $filtres['type'] ?? '',
            'batiment' => $filtres['batiment'] ?? '',
            'capacite_min' => $filtres['capacite_min'] ?? null,
        ], static fn($v) => $v !== '' && $v !== null);
        $ancre = '#explorer';
        require __DIR__ . '/../layout/pagination.php';
        unset($ancre);
        ?>
    <?php endif; ?>
</section>

<section class="catalogue-cta">
    <div class="catalogue-cta__inner">
        <div class="catalogue-cta__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/><path d="m9 16 2 2 4-5"/></svg>
        </div>
        <div>
            <h2 class="catalogue-cta__title">Un espace vous plaît ?</h2>
            <p class="catalogue-cta__text">Connectez-vous ou créez un compte pour réserver votre créneau en quelques secondes.</p>
        </div>
        <div class="catalogue-cta__actions">
            <?php if (!empty($profil)): ?>
                <a href="/reservations/create" class="btn btn--primary">Réserver une salle</a>
                <a href="/reservations" class="btn btn--outline">Mes réservations</a>
            <?php else: ?>
                <a href="/inscription" class="btn btn--primary">Créer un compte</a>
                <a href="/connexion" class="btn btn--outline">Se connecter</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
