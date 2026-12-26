<?php

$title = 'Utilisateurs';
$currentPage = 'utilisateurs';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$utilisateurs = $pagination->elements;

ob_start();
?>

<div class="admin-page-head">
    <div>
        <p class="eyebrow">Administration</p>
        <h1 class="admin-page-head__title">Utilisateurs</h1>
        <p class="admin-page-head__sub">Gérez les rôles et l’accès à la plateforme. <?= (int) $pagination->total ?> compte(s) enregistré(s).</p>
    </div>
    <div class="admin-page-head__badge">
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <span><?= (int) $pagination->total ?> utilisateurs</span>
    </div>
</div>

<div class="card">
    <?php if (empty($utilisateurs)): ?>
        <div class="empty-state" style="padding: 34px 20px;">
            <div class="empty-state__icon"><svg viewBox="0 0 24 24" width="42" height="42" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
            <div class="empty-state__title">Aucun utilisateur</div>
            <div class="empty-state__description">Les comptes créés apparaîtront ici.</div>
        </div>
    <?php else: ?>
        <div class="table-container" style="border:none; box-shadow:none; border-radius: 0 0 20px 20px;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Inscription</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($utilisateurs as $u): ?>
                    <?php $isSelf = !empty($profil) && (int) $profil['id'] === (int) $u->id; ?>
                    <tr>
                        <td>
                            <div class="user-cell">
                                <span class="user-cell__avatar"><?= $escape(mb_strtoupper(mb_substr((string) $u->nom, 0, 1))) ?></span>
                                <div>
                                    <strong><?= $escape($u->nom) ?></strong>
                                    <?php if ($isSelf): ?><span class="muted" style="font-size:.78rem;"> (vous)</span><?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td class="muted"><?= $escape($u->email) ?></td>
                        <td>
                            <?php if ($u->estAdministrateur()): ?>
                                <span class="role-pill role-pill--admin">Administrateur</span>
                            <?php else: ?>
                                <span class="role-pill">Responsable</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($u->estActif()): ?>
                                <span class="status status--active"><span class="status__dot"></span>Actif</span>
                            <?php else: ?>
                                <span class="status status--cancelled"><span class="status__dot"></span>Désactivé</span>
                            <?php endif; ?>
                        </td>
                        <td class="muted"><?= $escape($u->created_at ? $u->created_at->format('d/m/Y') : '—') ?></td>
                        <td>
                            <?php if ($isSelf): ?>
                                <span class="muted">—</span>
                            <?php else: ?>
                                <div style="display:flex; gap:8px; flex-wrap:wrap;">
                                    <form method="POST" action="/utilisateurs/<?= (int) $u->id ?>/role" style="display:inline;">
                                        <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                        <button type="submit" class="btn btn--ghost btn--small"><?= $u->estAdministrateur() ? 'Passer responsable' : 'Promouvoir admin' ?></button>
                                    </form>
                                    <form method="POST" action="/utilisateurs/<?= (int) $u->id ?>/actif" style="display:inline;" onsubmit="return confirm('Confirmer cette action ?');">
                                        <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                                        <button type="submit" class="btn btn--ghost btn--small" style="color: <?= $u->estActif() ? 'var(--danger)' : 'var(--success)' ?>;"><?= $u->estActif() ? 'Désactiver' : 'Réactiver' ?></button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div style="padding: 0 18px 18px;">
            <?php
            $chemin = '/utilisateurs';
            $filtres = [];
            require __DIR__ . '/../layout/pagination.php';
            ?>
        </div>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
