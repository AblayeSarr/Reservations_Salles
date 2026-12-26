<?php
// Attend : $pagination (PageResultat), $chemin, $filtres (paramètres d'URL à conserver), $ancre (optionnel).

if ($pagination->nombrePages > 1):
    $ancre = isset($ancre) && is_string($ancre) ? $ancre : '';
    $lien = static fn (int $page): string => htmlspecialchars(
        $chemin . '?' . http_build_query($filtres + ['page' => $page]) . $ancre,
        ENT_QUOTES,
        'UTF-8'
    );

    $debut = max(1, $pagination->page - 2);
    $fin = min($pagination->nombrePages, $pagination->page + 2);
?>
    <nav class="pagination" aria-label="Pagination">
        <div class="pagination__left">
            <?php if ($pagination->page > 1): ?>
                <a class="pagination__btn" href="<?= $lien($pagination->page - 1) ?>" rel="prev" aria-label="Page précédente">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    <span>Précédent</span>
                </a>
            <?php else: ?>
                <span class="pagination__btn is-disabled" aria-disabled="true">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                    <span>Précédent</span>
                </span>
            <?php endif; ?>
        </div>

        <div class="pagination__pages">
            <?php if ($debut > 1): ?>
                <a class="pagination__page" href="<?= $lien(1) ?>">1</a>
                <?php if ($debut > 2): ?><span class="pagination__dots">…</span><?php endif; ?>
            <?php endif; ?>

            <?php for ($p = $debut; $p <= $fin; $p++): ?>
                <?php if ($p === $pagination->page): ?>
                    <span class="pagination__page is-current" aria-current="page"><?= $p ?></span>
                <?php else: ?>
                    <a class="pagination__page" href="<?= $lien($p) ?>"><?= $p ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($fin < $pagination->nombrePages): ?>
                <?php if ($fin < $pagination->nombrePages - 1): ?><span class="pagination__dots">…</span><?php endif; ?>
                <a class="pagination__page" href="<?= $lien($pagination->nombrePages) ?>"><?= $pagination->nombrePages ?></a>
            <?php endif; ?>
        </div>

        <div class="pagination__right">
            <span class="pagination__info">Page <?= $pagination->page ?> / <?= $pagination->nombrePages ?></span>
            <?php if ($pagination->page < $pagination->nombrePages): ?>
                <a class="pagination__btn" href="<?= $lien($pagination->page + 1) ?>" rel="next" aria-label="Page suivante">
                    <span>Suivant</span>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                </a>
            <?php else: ?>
                <span class="pagination__btn is-disabled" aria-disabled="true">
                    <span>Suivant</span>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                </span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>
