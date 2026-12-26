<?php

$isEdit = ($mode ?? 'create') === 'edit';

$title = $isEdit ? 'Modifier la salle' : 'Nouvelle salle';
$currentPage = 'salles';
$action = $isEdit ? '/salles/' . (int) $salle->id . '/edit' : '/salles';

$escape = static function (mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

ob_start();
?>

<section class="page-hero page-hero--salles page-hero--compact">
    <div class="page-hero__bg" aria-hidden="true">
        <span class="page-hero__orb page-hero__orb--a"></span>
        <span class="page-hero__orb page-hero__orb--b"></span>
        <span class="page-hero__grid"></span>
    </div>
    <div class="page-hero__inner">
        <div class="page-hero__copy">
            <a href="/salles" class="back-link back-link--light">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                Retour aux salles
            </a>
            <p class="eyebrow eyebrow--light">Gestion des espaces</p>
            <h1 class="page-hero__title"><?= $escape($title) ?></h1>
            <p class="page-hero__lead"><?= $isEdit ? 'Mettez à jour les informations de la salle pour garder le catalogue fiable.' : 'Ajoutez une nouvelle salle pour la rendre disponible au catalogue et aux réservations.' ?></p>
        </div>
        <div class="page-hero__aside">
            <div class="detail-hero__icon">
                <svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
            </div>
        </div>
    </div>
</section>

<div class="form-shell">
    <div class="section-head" style="margin-bottom: 24px;">
        <p class="eyebrow">Formulaire</p>
        <h2 class="section-title" style="font-size:1.6rem;"><?= $isEdit ? 'Informations de la salle' : 'Créer un espace' ?></h2>
        <p class="section-lead">Les champs marqués d’un astérisque sont obligatoires.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert--error">
            <span class="alert__dot"></span>
            <div><strong>Veuillez corriger les erreurs ci-dessous.</strong> <?= count($errors) ?> champ(s) contient(ent) des erreurs.</div>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= $escape($action) ?>" enctype="multipart/form-data" class="form">
        <input type="hidden" name="_csrf" value="<?= $escape($csrf) ?>">

        <div class="form__group">
            <label for="nom">Nom de la salle <span class="required">*</span></label>
            <input type="text" id="nom" name="nom" value="<?= $escape($data['nom'] ?? '') ?>" placeholder="Ex : Amphithéâtre A" class="<?= isset($errors['nom']) ? 'input--error' : '' ?>">
            <?php foreach ($errors['nom'] ?? [] as $err): ?><span class="field-error"><?= $escape($err) ?></span><?php endforeach; ?>
        </div>

        <div class="form__group">
            <label for="batiment">Bâtiment <span class="required">*</span></label>
            <input type="text" id="batiment" name="batiment" value="<?= $escape($data['batiment'] ?? '') ?>" placeholder="Ex : Bâtiment Principal" class="<?= isset($errors['batiment']) ? 'input--error' : '' ?>">
            <?php foreach ($errors['batiment'] ?? [] as $err): ?><span class="field-error"><?= $escape($err) ?></span><?php endforeach; ?>
        </div>

        <div class="form__row">
            <div class="form__group">
                <label for="capacite">Capacité <span class="required">*</span></label>
                <input type="number" id="capacite" name="capacite" min="1" max="1000" value="<?= $escape($data['capacite'] ?? '') ?>" placeholder="Ex : 50" class="<?= isset($errors['capacite']) ? 'input--error' : '' ?>">
                <?php foreach ($errors['capacite'] ?? [] as $err): ?><span class="field-error"><?= $escape($err) ?></span><?php endforeach; ?>
            </div>
            <div class="form__group">
                <label for="type">Type <span class="required">*</span></label>
                <select id="type" name="type" class="<?= isset($errors['type']) ? 'input--error' : '' ?>">
                    <option value="">-- Choisir un type --</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= $escape($type) ?>" <?= (($data['type'] ?? '') === $type) ? 'selected' : '' ?>><?= $escape(ucfirst($type)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php foreach ($errors['type'] ?? [] as $err): ?><span class="field-error"><?= $escape($err) ?></span><?php endforeach; ?>
            </div>
        </div>

        <div class="form__group">
            <label for="image">Image principale (couverture) <span class="required">*</span></label>
            <div class="image-upload<?= isset($errors['image']) ? ' image-upload--error' : '' ?>">
                <div class="image-upload__preview" aria-hidden="true">
                    <?php if (!empty($imageAffichee)): ?>
                        <img src="<?= $escape($imageAffichee) ?>" alt="">
                    <?php else: ?>
                        <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg>
                    <?php endif; ?>
                </div>
                <div class="image-upload__content">
                    <p class="image-upload__title"><?= $isEdit ? 'Remplacer l’image principale' : 'Ajouter la photo principale de la salle' ?></p>
                    <p class="image-upload__hint">Téléversez un fichier (JPG, PNG, WebP · 4 Mo max) <strong>ou</strong> indiquez une URL d’image. <?= $isEdit ? 'Laissez vide pour conserver l’image actuelle.' : 'Cette image sera la couverture de la salle.' ?></p>
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="image-upload__input">

                    <label for="image_url" class="image-upload__url-label">URL de l’image principale</label>
                    <input type="url" id="image_url" name="image_url" value="<?= $escape($data['image_url'] ?? '') ?>" placeholder="https://exemple.com/photo-salle.jpg" class="image-upload__url-input<?= isset($errors['image']) ? ' input--error' : '' ?>">
                </div>
            </div>
            <?php foreach ($errors['image'] ?? [] as $err): ?><span class="field-error"><?= $escape($err) ?></span><?php endforeach; ?>
        </div>

        <div class="form__group">
            <label for="photos">Galerie photos (3 à 7 images recommandées)</label>
            <p class="image-upload__hint" style="margin-bottom:10px;">Ajoutez plusieurs photos sous différents angles (vue d'ensemble, places, tableau/écran, accès...) pour que le client ait une idée précise de la salle. Recommandé : <strong>3 à 7 images</strong> au total (couverture incluse), maximum 7.</p>
            <input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple class="image-upload__input">
            <label for="photos_urls" class="image-upload__url-label">URLs des photos supplémentaires (une par ligne)</label>
            <textarea id="photos_urls" name="photos_urls" rows="4" placeholder="https://exemple.com/salle-angle-1.jpg&#10;https://exemple.com/salle-angle-2.jpg" class="image-upload__url-input<?= isset($errors['photos']) ? ' input--error' : '' ?>"><?= $escape($data['photos_urls'] ?? '') ?></textarea>
            <?php foreach ($errors['photos'] ?? [] as $err): ?><span class="field-error"><?= $escape($err) ?></span><?php endforeach; ?>

            <?php if (!empty($galerie)): ?>
                <?php $conservees = is_array($data['photos_keep'] ?? null) ? $data['photos_keep'] : null; ?>
                <div class="gallery-admin">
                    <input type="hidden" name="photos_keep[]" value="">
                    <p class="gallery-admin__title">Photos actuelles (décochez pour retirer)</p>
                    <div class="gallery-admin__grid">
                        <?php foreach ($galerie as $img): ?>
                            <?php $src = is_object($img) ? ($img->chemin ?? '') : (string) $img; ?>
                            <?php if ($src !== ''): ?>
                                <label class="gallery-admin__item gallery-admin__item--selectable">
                                    <img src="<?= $escape($src) ?>" alt="Photo de la salle" loading="lazy">
                                    <span class="gallery-admin__keep">
                                        <input type="checkbox" name="photos_keep[]" value="<?= $escape($src) ?>"<?= $conservees === null || in_array($src, $conservees, true) ? ' checked' : '' ?>>
                                        <span>Conserver</span>
                                    </span>
                                </label>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="form__group form__group--checkbox">
            <label>
                <input type="hidden" name="active" value="0">
                <input type="checkbox" name="active" value="1" <?= (($data['active'] ?? true) ? 'checked' : '') ?>>
                <span>Salle active et disponible à la réservation</span>
            </label>
        </div>

        <div class="form__actions">
            <a href="/salles" class="btn btn--ghost">Annuler</a>
            <button type="submit" class="btn btn--primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                <?= $isEdit ? 'Mettre à jour' : 'Créer la salle' ?>
            </button>
        </div>
    </form>
</div>

<?php
$content = ob_get_clean();
require __DIR__ . '/../layout/base.php';
