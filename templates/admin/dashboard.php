<?php

$title = 'Administration';
$currentPage = 'admin';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$stats = $stats ?? [];
$sallesPopulaires = $sallesPopulaires ?? [];
$aVenir = $aVenir ?? [];
$recentes = $recentes ?? [];

ob_start();
?>

<div class="admin-page-head admin-page-head--hero">
    <div>
        <p class="eyebrow">Espace administrateur</p>
        <h1 class="admin-page-head__title">Tableau de bord</h1>
        <p class="admin-page-head__sub">Supervisez les salles, les réservations et les utilisateurs depuis une vue d’ensemble claire.</p>
    </div>
    <div class="admin-page-head__actions">
        <a href="/salles/create" class="btn btn--primary">+ Nouvelle salle</a>
        <a href="/utilisateurs" class="btn btn--secondary">Gérer les utilisateurs</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-card__icon stat-card__icon--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
        </div>
        <div class="stat-card__content">
            <div class="stat-card__label">Salles actives</div>
            <div class="stat-card__value"><?= (int) ($stats['sallesActives'] ?? 0) ?> <span class="muted" style="font-size:.85rem;font-weight:600;">/ <?= (int) ($stats['totalSalles'] ?? 0) ?></span></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card__icon stat-card__icon--success">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 11l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
        </div>
        <div class="stat-card__content">
            <div class="stat-card__label">Réservations confirmées</div>
            <div class="stat-card__value"><?= (int) ($stats['reservationsConfirmees'] ?? 0) ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card__icon stat-card__icon--warning">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
        </div>
        <div class="stat-card__content">
            <div class="stat-card__label">Aujourd'hui</div>
            <div class="stat-card__value"><?= (int) ($stats['reservationsAujourdhui'] ?? 0) ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-card__icon stat-card__icon--info">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-card__content">
            <div class="stat-card__label">Utilisateurs</div>
            <div class="stat-card__value"><?= (int) ($stats['utilisateurs'] ?? 0) ?> <span class="muted" style="font-size:.85rem;font-weight:600;">dont <?= (int) ($stats['admins'] ?? 0) ?> admin(s)</span></div>
        </div>
    </div>
</div>

<div class="admin-grid">
    <div class="card">
        <div class="card__header">
            <h3 class="card__title">Salles les plus utilisées</h3>
            <a href="/salles" class="btn btn--ghost btn--small">Voir les salles</a>
        </div>
        <?php if (empty($sallesPopulaires)): ?>
            <div class="empty-state" style="padding:28px;">
                <div class="empty-state__title">Aucune donnée</div>
                <div class="empty-state__description">Les statistiques apparaîtront après les premières réservations.</div>
            </div>
        <?php else: ?>
            <div class="table-container" style="border:none; box-shadow:none;">
                <table class="table">
                    <thead><tr><th>Salle</th><th>Bâtiment</th><th>Réservations confirmées</th></tr></thead>
                    <tbody>
                    <?php foreach ($sallesPopulaires as $item): ?>
                        <tr>
                            <td><strong><?= $escape($item['nom']) ?></strong></td>
                            <td class="muted"><?= $escape($item['batiment']) ?></td>
                            <td><span class="badge badge--cours"><?= (int) $item['total'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card__header">
            <h3 class="card__title">Réservations à venir</h3>
            <a href="/reservations" class="btn btn--ghost btn--small">Voir tout</a>
        </div>
        <?php if (empty($aVenir)): ?>
            <div class="empty-state" style="padding:28px;">
                <div class="empty-state__title">Aucune réservation à venir</div>
                <div class="empty-state__description">Les prochaines réservations confirmées s'afficheront ici.</div>
            </div>
        <?php else: ?>
            <div class="table-container" style="border:none; box-shadow:none;">
                <table class="table">
                    <thead><tr><th>Salle</th><th>Date</th><th>Responsable</th></tr></thead>
                    <tbody>
                    <?php foreach ($aVenir as $resa): ?>
                        <tr>
                            <td><a class="table__link" href="/reservations/<?= (int) $resa->id ?>"><?= $escape($resa->salle->nom ?? 'Salle') ?></a></td>
                            <td>
                                <div style="font-weight:600;"><?= $escape($resa->date_debut->format('d/m/Y')) ?></div>
                                <div class="muted" style="font-size:.8rem;"><?= $escape($resa->date_debut->format('H:i')) ?> <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" style="vertical-align:-1px;"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg> <?= $escape($resa->date_fin->format('H:i')) ?></div>
                            </td>
                            <td class="muted"><?= $escape($resa->responsable) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="margin-top:22px;">
    <div class="card__header">
        <h3 class="card__title">Réservations récentes</h3>
        <span class="muted" style="font-size:.86rem;">Supervision et annulation si nécessaire</span>
    </div>
    <?php if (empty($recentes)): ?>
        <div class="empty-state" style="padding:28px;">
            <div class="empty-state__title">Aucune réservation</div>
        </div>
    <?php else: ?>
        <div class="table-container" style="border:none; box-shadow:none;">
            <table class="table">
                <thead><tr><th>Salle</th><th>Responsable</th><th>Période</th><th>Statut</th><th>Action</th></tr></thead>
                <tbody>
                <?php foreach ($recentes as $resa): ?>
                    <tr>
                        <td><a class="table__link" href="/reservations/<?= (int) $resa->id ?>"><?= $escape($resa->salle->nom ?? 'Salle') ?></a></td>
                        <td>
                            <div><?= $escape($resa->responsable) ?></div>
                            <div class="muted" style="font-size:.8rem;"><?= $escape($resa->email) ?></div>
                        </td>
                        <td class="muted"><?= $escape($resa->date_debut->format('d/m/Y H:i')) ?></td>
                        <td>
                            <?php if ($resa->statut === 'confirmée'): ?>
                                <span class="status status--confirmed"><span class="status__dot"></span>Confirmée</span>
                            <?php else: ?>
                                <span class="status status--cancelled"><span class="status__dot"></span>Annulée</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($resa->statut === 'confirmée'): ?>
                                <form method="POST" action="/reservations/<?= (int) $resa->id ?>/cancel" style="display:inline;" onsubmit="return confirm('Annuler cette réservation ?');">
                                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                    <button type="submit" class="btn btn--danger-outline btn--small">Annuler</button>
                                </form>
                            <?php else: ?>
                                <span class="muted">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
