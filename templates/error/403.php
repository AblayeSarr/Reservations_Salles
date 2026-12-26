<?php

$title = '403 — Accès refusé';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

ob_start();
?>

<div class="error-page">
    <div class="error-page__code">403</div>

    <h2 class="error-page__title">Accès refusé</h2>

    <p class="error-page__message"><?= $escape($message) ?></p>

    <a href="/" class="btn btn--primary">Retour à l'accueil</a>
</div>

<?php

$content = ob_get_clean();

include __DIR__ . '/../layout/base.php';
