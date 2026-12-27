<?php

$title = $title ?? 'ReservationSalles';
$content = $content ?? '';
$currentPage = $currentPage ?? '';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$isAdmin = !empty($profil['admin']);

$navClass = static function (string $page) use ($currentPage): string {
    return 'site-nav__link' . ($currentPage === $page ? ' is-active' : '');
};

$adminClass = static function (string $page) use ($currentPage): string {
    return 'admin-nav__link' . ($currentPage === $page ? ' is-active' : '');
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $escape($title) ?> — ReservationSalles</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Allura&family=Cinzel:wght@500;600;700&family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body class="<?= $isAdmin ? 'admin-mode' : '' ?>">
<svg width="0" height="0" aria-hidden="true" focusable="false" style="position:absolute;width:0;height:0;overflow:hidden">
  <defs>
    <filter id="icon-sketch" x="-5%" y="-5%" width="110%" height="110%" color-interpolation-filters="sRGB">
      <feTurbulence type="turbulence" baseFrequency="0.035" numOctaves="2" seed="2" result="noise"/>
      <feDisplacementMap in="SourceGraphic" in2="noise" scale="0.8" xChannelSelector="R" yChannelSelector="G"/>
    </filter>
  </defs>
</svg>

<?php if ($isAdmin): ?>
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div class="admin-sidebar__top">
                <a href="/admin" class="admin-brand">
                    <span class="admin-brand__mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 21h18M5 21V7l7-4 7 4v14"/>
                            <path d="M9 21v-6h6v6M9 10h.01M15 10h.01M12 10h.01"/>
                        </svg>
                    </span>
                    <span class="admin-brand__text">
                        <strong>ReservationSalles</strong>
                        <small>Espace admin</small>
                    </span>
                </a>
            </div>

            <nav class="admin-nav">
                <p class="admin-nav__label">Principal</p>
                <a href="/admin" class="<?= $adminClass('admin') ?>">
                    <span class="admin-nav__icon">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
                    </span>
                    <span>Tableau de bord</span>
                </a>

                <p class="admin-nav__label">Gestion</p>
                <a href="/salles" class="<?= $adminClass('salles') ?>">
                    <span class="admin-nav__icon">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
                    </span>
                    <span>Salles</span>
                </a>
                <a href="/reservations" class="<?= $adminClass('reservations') ?>">
                    <span class="admin-nav__icon">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    </span>
                    <span>Réservations</span>
                </a>
                <a href="/utilisateurs" class="<?= $adminClass('utilisateurs') ?>">
                    <span class="admin-nav__icon">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </span>
                    <span>Utilisateurs</span>
                </a>
            </nav>

            <div class="admin-sidebar__bottom">
                <div class="admin-user">
                    <div class="admin-user__avatar"><?= $escape(mb_strtoupper(mb_substr($profil['nom'], 0, 1))) ?></div>
                    <div class="admin-user__meta">
                        <strong><?= $escape($profil['nom']) ?></strong>
                        <span>Administrateur</span>
                    </div>
                </div>
                <form method="POST" action="/deconnexion">
                    <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                    <button type="submit" class="admin-logout">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Se déconnecter</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div>
                    <p class="admin-topbar__eyebrow">ReservationSalles</p>
                    <h2 class="admin-topbar__title"><?= $escape($title) ?></h2>
                </div>
                <div class="admin-topbar__right">
                    <span class="admin-topbar__date"><?= $escape(date('d/m/Y')) ?></span>
                </div>
            </header>

            <div class="admin-content">
                <?php if (!empty($_SESSION['success'])): ?>
                    <div class="alert alert--success"><span class="alert__dot"></span><div><?= $escape($_SESSION['success']) ?></div></div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>
                <?php if (!empty($_SESSION['error'])): ?>
                    <div class="alert alert--error"><span class="alert__dot"></span><div><?= $escape($_SESSION['error']) ?></div></div>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <?= $content ?>
            </div>
        </div>
    </div>

<?php else: ?>
    <header class="site-header">
        <div class="container site-header__inner">
            <a href="/" class="brand">
                <span class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 21h18M5 21V7l7-4 7 4v14"/>
                        <path d="M9 21v-6h6v6M9 10h.01M15 10h.01M12 10h.01"/>
                    </svg>
                </span>
                <span class="brand__name">Reservation<span>Salles</span></span>
            </a>

            <button class="site-nav__toggle" type="button" aria-label="Menu" onclick="document.body.classList.toggle('nav-open')">
                <span></span><span></span><span></span>
            </button>

            <nav class="site-nav">
                <a href="/" class="<?= $navClass('home') ?>">Accueil</a>
                <a href="/catalogue" class="<?= $navClass('catalogue') ?>">Catalogue</a>
                <a href="/salles" class="<?= $navClass('salles') ?>">Salles</a>
                <a href="/reservations" class="<?= $navClass('reservations') ?>"><?= !empty($profil) ? 'Mes réservations' : 'Réservations' ?></a>
            </nav>

            <div class="site-header__actions">
                <?php if (!empty($profil)): ?>
                    <a href="/reservations/create" class="btn btn--primary btn--small">Réserver</a>
                    <div class="user-pill">
                        <span class="user-pill__avatar"><?= $escape(mb_strtoupper(mb_substr($profil['nom'], 0, 1))) ?></span>
                        <span class="user-pill__name"><?= $escape($profil['nom']) ?></span>
                    </div>
                    <form method="POST" action="/deconnexion" class="inline-form">
                        <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">
                        <button type="submit" class="btn btn--ghost btn--small">Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a href="/connexion" class="btn btn--ghost btn--small">Connexion</a>
                    <a href="/inscription" class="btn btn--primary btn--small">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="site-main">
        <div class="container">
            <?php if (!empty($_SESSION['success'])): ?>
                <div class="alert alert--success"><span class="alert__dot"></span><div><?= $escape($_SESSION['success']) ?></div></div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert alert--error"><span class="alert__dot"></span><div><?= $escape($_SESSION['error']) ?></div></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <?= $content ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container site-footer__inner">
            <div class="site-footer__brand">
                <div class="brand brand--footer">
                    <span class="brand__mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 21h18M5 21V7l7-4 7 4v14"/>
                            <path d="M9 21v-6h6v6"/>
                        </svg>
                    </span>
                    <span class="brand__name">Reservation<span>Salles</span></span>
                </div>
                <p class="site-footer__tagline">La plateforme simple pour réserver les espaces de votre université.</p>
            </div>

            <div class="site-footer__links">
                <p class="site-footer__heading">Navigation</p>
                <a href="/">Accueil</a>
                <a href="/catalogue">Catalogue</a>
                <a href="/salles">Salles</a>
                <a href="/connexion">Connexion</a>
                <a href="/inscription">Inscription</a>
            </div>

            <div class="site-footer__contact">
                <p class="site-footer__heading">Nous contacter</p>
                <p class="site-footer__contact-text">Suivez-nous ou écrivez-nous sur les réseaux sociaux.</p>
                <div class="social-links">
                    <a class="social-link" href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5.02 3.66 9.18 8.44 9.94v-7.03H7.9v-2.91h2.54V9.85c0-2.52 1.49-3.92 3.78-3.92 1.1 0 2.24.2 2.24.2v2.47H15.2c-1.24 0-1.63.78-1.63 1.58v1.88h2.78l-.44 2.91h-2.34V20A10 10 0 0 0 22 12.06Z"/></svg>
                    </a>
                    <a class="social-link" href="https://wa.me/" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp" title="WhatsApp">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12.04 2a9.9 9.9 0 0 0-8.5 15.03L2.3 21.7l4.8-1.2A9.9 9.9 0 1 0 12.04 2Zm0 1.8a8.1 8.1 0 0 1 6.93 12.33l-.2.32.74 2.7-2.78-.7-.3.18A8.1 8.1 0 1 1 12.04 3.8Zm-3.5 3.52c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5s1.07 2.9 1.22 3.1c.15.2 2.06 3.3 5.1 4.5.71.28 1.27.45 1.7.58.72.2 1.37.17 1.88.1.58-.08 1.78-.73 2.03-1.43.25-.7.25-1.3.17-1.43-.07-.13-.27-.2-.57-.35-.3-.15-1.78-.88-2.06-.98-.27-.1-.47-.15-.67.15-.2.3-.77.98-.95 1.18-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.8-1.67-2.1-.18-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.64-.93-2.25-.24-.58-.5-.5-.67-.5h-.23Z"/></svg>
                    </a>
                    <a class="social-link" href="https://x.com/" target="_blank" rel="noopener noreferrer" aria-label="X" title="X">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                    <a class="social-link" href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2Zm0 1.8A3.7 3.7 0 0 0 3.8 7.5v9a3.7 3.7 0 0 0 3.7 3.7h9a3.7 3.7 0 0 0 3.7-3.7v-9a3.7 3.7 0 0 0-3.7-3.7h-9Zm10.2 1.35a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4Z"/></svg>
                    </a>
                </div>
            </div>

            <p class="site-footer__copy">© <?= date('Y') ?> ReservationSalles. Tous droits réservés.</p>
        </div>
    </footer>
<?php endif; ?>

<script>
document.addEventListener('click', function (e) {
  const btn = e.target.closest('[data-password-toggle]');
  if (!btn) return;
  const id = btn.getAttribute('data-password-toggle');
  const input = id ? document.getElementById(id) : btn.parentElement.querySelector('input');
  if (!input) return;
  const show = input.type === 'password';
  input.type = show ? 'text' : 'password';
  btn.classList.toggle('is-visible', show);
  btn.setAttribute('aria-label', show ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
  btn.setAttribute('aria-pressed', show ? 'true' : 'false');
});

// Un double clic enverrait le formulaire deux fois, le second avec un jeton périmé.
document.addEventListener('submit', function (e) {
  const form = e.target;
  if (e.defaultPrevented || form.method !== 'post') return;
  if (form.dataset.envoye) { e.preventDefault(); return; }
  form.dataset.envoye = '1';
  form.setAttribute('aria-busy', 'true');
});
// Retour arrière du navigateur : le formulaire doit pouvoir resservir.
window.addEventListener('pageshow', function () {
  document.querySelectorAll('form[data-envoye]').forEach(function (form) {
    delete form.dataset.envoye;
    form.removeAttribute('aria-busy');
  });
});
</script>
</body>
</html>
