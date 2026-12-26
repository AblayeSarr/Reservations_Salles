<?php
$title = 'Accueil';
$currentPage = 'home';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$catalogue = $catalogue ?? [];
$stats = $stats ?? ['totalSalles' => 0, 'capaciteTotale' => 0, 'reservationsConfirmees' => 0];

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

ob_start();
?>

<section class="hero hero--photo">
    <div class="hero__bg" aria-hidden="true">
        <img src="/assets/hero-ucad.jpg" alt="Façade de la bibliothèque universitaire de l'UCAD à Dakar, Sénégal" class="hero__bg-image">
        <div class="hero__bg-overlay"></div>
    </div>
    <div class="hero__inner">
        <div class="hero__copy">
            <p class="eyebrow">Plateforme universitaire · Sénégal</p>
            <h1 class="hero__title">Réservez la bonne salle, <span class="hero__accent">au bon moment.</span></h1>
            <p class="hero__lead">
                Consultez le catalogue des espaces, vérifiez la capacité et réservez en quelques secondes.
                Fini les échanges d'emails et les doublons d'horaires.
            </p>
            <div class="hero__actions">
                <a href="/catalogue" class="btn btn--primary">Explorer le catalogue</a>
                <?php if (!empty($profil)): ?>
                    <a href="/reservations/create" class="btn btn--outline">Nouvelle réservation</a>
                <?php else: ?>
                    <a href="/inscription" class="btn btn--outline">Créer un compte</a>
                <?php endif; ?>
            </div>
            <div class="hero__trust">
                <div class="hero__trust-item"><strong><?= (int) $stats['totalSalles'] ?></strong><span>salles disponibles</span></div>
                <div class="hero__trust-item"><strong><?= (int) $stats['capaciteTotale'] ?></strong><span>places au total</span></div>
                <div class="hero__trust-item"><strong><?= (int) $stats['reservationsConfirmees'] ?></strong><span>réservations confirmées</span></div>
            </div>

            <p class="hero__context">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                Gestion des salles et des créneaux pour les universités sénégalaises.
            </p>


        </div>


    </div>
</section>

<section class="features">
    <div class="section-head section-head--center">
        <p class="eyebrow">Comment ça marche</p>
        <h2 class="section-title">Une réservation simple, du début à la fin</h2>
    </div>
    <div class="features__grid">
        <div class="feature">
            <div class="feature__icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></div>
            <h3 class="feature__title">Parcourez le catalogue</h3>
            <p class="feature__text">Découvrez les salles disponibles, leur capacité et leur type en un coup d'œil.</p>
        </div>
        <div class="feature">
            <div class="feature__icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><path d="M20 8v6"/><path d="M23 11h-6"/></svg></div>
            <h3 class="feature__title">Créez votre compte</h3>
            <p class="feature__text">Inscrivez-vous en quelques secondes pour pouvoir réserver un créneau.</p>
        </div>
        <div class="feature">
            <div class="feature__icon"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 11l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg></div>
            <h3 class="feature__title">Réservez en confiance</h3>
            <p class="feature__text">Le système vérifie automatiquement les conflits pour garantir votre créneau.</p>
        </div>
    </div>
</section>

<section class="catalogue" id="catalogue">
    <div class="section-head section-head--row">
        <div>
            <p class="eyebrow">Catalogue</p>
            <h2 class="section-title">Nos espaces disponibles</h2>
            <p class="section-lead">Choisissez la salle adaptée à votre cours, réunion ou événement.</p>
        </div>
        <a href="/catalogue" class="btn btn--ghost">Voir tout le catalogue
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" style="vertical-align:-2px;"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
    </div>

    <?php if (empty($catalogue)): ?>
        <div class="empty-state">
            <div class="empty-state__icon"><svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6M9 10h.01M15 10h.01M12 10h.01"/></svg></div>
            <div class="empty-state__title">Aucune salle disponible pour le moment</div>
            <div class="empty-state__description">Le catalogue sera bientôt rempli. Revenez un peu plus tard.</div>
        </div>
    <?php else: ?>
        <div class="catalogue__grid">
            <?php foreach ($catalogue as $salle): ?>
                <?php
                    $type = (string) $salle->type;
                    $label = $typeLabels[$type] ?? ucfirst($type);
                    $icon = $typeIcons[$type] ?? '<svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>';
                ?>
                <article class="room-card">
                    <div class="room-card__top">
                        <div class="room-card__icon"><?= $icon ?></div>
                        <span class="badge badge--<?= $escape($type) ?>"><?= $escape($label) ?></span>
                    </div>
                    <h3 class="room-card__name"><?= $escape($salle->nom) ?></h3>
                    <p class="room-card__building">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= $escape($salle->batiment) ?>
                    </p>
                    <div class="room-card__meta">
                        <span class="room-card__capacity">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                            <strong><?= (int) $salle->capacite ?></strong> places
                        </span>
                        <span class="status status--active"><span class="status__dot"></span>Disponible</span>
                    </div>
                    <div class="room-card__actions">
                        <a href="/salles/<?= (int) $salle->id ?>" class="btn btn--ghost btn--small">Détails</a>
                        <a href="/reservations/create?salle_id=<?= (int) $salle->id ?>" class="btn btn--primary btn--small">Réserver</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <?php
        $chemin = '/';
        $filtres = [];
        $ancre = '#catalogue';
        require __DIR__ . '/layout/pagination.php';
        unset($ancre);
        ?>
    <?php endif; ?>
</section>

<section class="cta-banner">
    <div class="cta-banner__inner">
        <div>
            <h2 class="cta-banner__title">Prêt à réserver votre espace ?</h2>
            <p class="cta-banner__text">Créez un compte en une minute et trouvez la salle idéale pour votre prochain cours ou réunion.</p>
        </div>
        <div class="cta-banner__actions">
            <?php if (!empty($profil)): ?>
                <a href="/reservations/create" class="btn btn--primary">Réserver une salle</a>
            <?php else: ?>
                <a href="/inscription" class="btn btn--primary">Créer un compte</a>
                <a href="/connexion" class="btn btn--outline-light">Se connecter</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
require __DIR__ . '/layout/base.php';
