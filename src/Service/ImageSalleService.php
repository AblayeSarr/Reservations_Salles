<?php

namespace App\Service;

use App\Model\Salle;

class ImageSalleService
{
    public const TAILLE_MAX = 4 * 1024 * 1024;
    private const DOSSIER_PUBLIC = '/assets/salles';

    /** @var array<string, string> */
    private const MIME_EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /** @var array<int, string> */
    private const VISUELS_PAR_SALLE = [
        1 => '/assets/catalogue-amphitheatre.jpg',
        2 => '/assets/catalogue-cours-2.jpg',
        3 => '/assets/catalogue-laboratoire.jpg',
        4 => '/assets/catalogue-informatique.jpg',
        5 => '/assets/catalogue-reunion.jpg',
        6 => '/assets/catalogue-dev-web.jpg',
        73 => '/assets/catalogue-informatique-3.jpg',
    ];

    /** @var array<string, list<string>> */
    private const VISUELS_PAR_TYPE = [
        'cours' => ['/assets/catalogue-cours.jpg'],
        'informatique' => [
            '/assets/catalogue-informatique.jpg',
            '/assets/catalogue-informatique-2.jpg',
            '/assets/catalogue-informatique-3.jpg',
        ],
        'laboratoire' => ['/assets/catalogue-laboratoire.jpg'],
        'amphitheatre' => ['/assets/catalogue-amphitheatre.jpg'],
        'reunion' => ['/assets/catalogue-reunion.jpg'],
    ];

    public function dossierAbsolu(): string
    {
        return dirname(__DIR__, 2) . '/public' . self::DOSSIER_PUBLIC;
    }

    public function estImageTeleversee(?string $chemin): bool
    {
        return $chemin !== null
            && preg_match('#^' . self::DOSSIER_PUBLIC . '/salle-[a-f0-9]{16}\.(jpg|png|webp)$#', $chemin) === 1;
    }

    public function estUrlImage(?string $valeur): bool
    {
        if (!is_string($valeur) || $valeur === '' || strlen($valeur) > 500) {
            return false;
        }

        if (filter_var($valeur, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $parts = parse_url($valeur);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = (string) ($parts['host'] ?? '');

        return in_array($scheme, ['http', 'https'], true) && $host !== '';
    }

    public function resoudre(Salle $salle): ?string
    {
        $image = $salle->image;
        if (is_string($image) && ($this->estImageTeleversee($image) || $this->estUrlImage($image))) {
            return $image;
        }

        $id = (int) $salle->id;
        if (isset(self::VISUELS_PAR_SALLE[$id])) {
            return self::VISUELS_PAR_SALLE[$id];
        }

        $variants = self::VISUELS_PAR_TYPE[(string) $salle->type] ?? [];
        if ($variants === []) {
            return null;
        }

        return $variants[abs(crc32((string) $salle->nom)) % count($variants)];
    }

    /**
     * @return list<string>
     */
    public function resoudreGalerie(Salle $salle): array
    {
        $images = [];
        try {
            $rows = \App\Model\SalleImage::query()
                ->where('salle_id', (int) $salle->id)
                ->orderBy('position')
                ->orderBy('id')
                ->pluck('chemin')
                ->all();
            foreach ($rows as $chemin) {
                if (is_string($chemin) && trim($chemin) !== '') {
                    $images[] = trim($chemin);
                }
            }
        } catch (\Throwable $e) {
            // table absente ou DB indisponible : fallback silencieux
        }

        $cover = $this->resoudre($salle);
        if ($cover !== null && $cover !== '') {
            array_unshift($images, $cover);
        }

        $images = array_values(array_unique(array_filter($images, fn($v) => is_string($v) && $v !== '')));
        return $images;
    }

    public function nombrePhotos(Salle $salle): int
    {
        $n = 0;
        try {
            $n = (int) \App\Model\SalleImage::query()->where('salle_id', (int) $salle->id)->count();
        } catch (\Throwable $e) {
            $n = 0;
        }
        if ($n <= 0 && $this->resoudre($salle) !== null) {
            return 1;
        }
        return $n;
    }

    /**
     * @param array<string, mixed>|null $fichier
     * @return array{image: ?string, errors: array<string, list<string>>}
     */
    public function traiter(?array $fichier, ?string $url, bool $obligatoire): array
    {
        $url = is_string($url) ? trim($url) : null;
        $aFichier = $fichier !== null && ($fichier['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;

        if ($aFichier && $url !== null && $url !== '') {
            return [
                'image' => null,
                'errors' => ['image' => ['Choisissez soit un fichier, soit une URL (pas les deux).']],
            ];
        }

        if ($url !== null && $url !== '') {
            if (!$this->estUrlImage($url)) {
                return [
                    'image' => null,
                    'errors' => ['image' => ['L’URL de l’image est invalide (utilisez un lien http ou https).']],
                ];
            }

            return ['image' => $url, 'errors' => []];
        }

        if (!$aFichier) {
            if ($obligatoire) {
                return [
                    'image' => null,
                    'errors' => ['image' => ['Ajoutez une image : téléversez un fichier ou indiquez une URL.']],
                ];
            }

            return ['image' => null, 'errors' => []];
        }

        return $this->upload($fichier, $obligatoire);
    }

    /**
     * @param array<string, mixed>|null $fichier
     * @return array{image: ?string, errors: array<string, list<string>>}
     */
    public function upload(?array $fichier, bool $obligatoire): array
    {
        if ($fichier === null || ($fichier['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            if ($obligatoire) {
                return [
                    'image' => null,
                    'errors' => ['image' => ['Ajoutez une image : téléversez un fichier ou indiquez une URL.']],
                ];
            }

            return ['image' => null, 'errors' => []];
        }

        $code = (int) ($fichier['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($code !== UPLOAD_ERR_OK) {
            return [
                'image' => null,
                'errors' => ['image' => [$this->messageErreurUpload($code)]],
            ];
        }

        $tmp = (string) ($fichier['tmp_name'] ?? '');
        $taille = (int) ($fichier['size'] ?? 0);

        if (!is_uploaded_file($tmp)) {
            return ['image' => null, 'errors' => ['image' => ['Fichier téléversé invalide.']]];
        }

        if ($taille <= 0 || $taille > self::TAILLE_MAX) {
            return [
                'image' => null,
                'errors' => ['image' => ['L’image ne doit pas dépasser 4 Mo.']],
            ];
        }

        $mime = (string) (new \finfo(FILEINFO_MIME_TYPE))->file($tmp);
        $extension = self::MIME_EXTENSIONS[$mime] ?? null;

        if ($extension === null) {
            return [
                'image' => null,
                'errors' => ['image' => ['Format non accepté : utilisez JPG, PNG ou WebP.']],
            ];
        }

        $dimensions = @getimagesize($tmp);
        if ($dimensions === false || $dimensions[0] < 200 || $dimensions[1] < 120) {
            return [
                'image' => null,
                'errors' => ['image' => ['L’image est illisible ou trop petite (200 × 120 px minimum).']],
            ];
        }

        $dossier = $this->dossierAbsolu();
        if (!is_dir($dossier) && !mkdir($dossier, 0755, true) && !is_dir($dossier)) {
            return [
                'image' => null,
                'errors' => ['image' => ['Impossible de créer le dossier des images.']],
            ];
        }

        $nomFichier = 'salle-' . bin2hex(random_bytes(8)) . '.' . $extension;
        $cheminAbsolu = $dossier . '/' . $nomFichier;

        if (!move_uploaded_file($tmp, $cheminAbsolu)) {
            return [
                'image' => null,
                'errors' => ['image' => ['Le téléversement a échoué. Réessayez.']],
            ];
        }

        @chmod($cheminAbsolu, 0644);

        return ['image' => self::DOSSIER_PUBLIC . '/' . $nomFichier, 'errors' => []];
    }

    public function supprimer(?string $chemin): void
    {
        if (!$this->estImageTeleversee($chemin)) {
            return;
        }

        $absolu = dirname(__DIR__, 2) . '/public' . $chemin;
        if (is_file($absolu)) {
            @unlink($absolu);
        }
    }

    /**
     * Détermine la couverture et la liste finale des photos (couverture en tête).
     *
     * Une couverture décochée dans la galerie est remplacée par la première photo
     * restante. S'il n'en reste aucune, la salle retrouve son illustration par défaut.
     *
     * @param list<string> $galerieAvant photos enregistrées avant la modification
     * @param list<string> $galerie photos conservées ou ajoutées
     * @return array{couverture: ?string, images: list<string>}
     */
    public function composerPhotos(
        ?string $couvertureEnvoyee,
        ?string $couvertureActuelle,
        array $galerieAvant,
        array $galerie,
        int $max = 7
    ): array {
        $decochee = in_array($couvertureActuelle, $galerieAvant, true)
            && !in_array($couvertureActuelle, $galerie, true);
        $couverture = $decochee ? null : $couvertureActuelle;

        // Le formulaire renvoie l'URL actuelle préremplie : ce n'est pas un remplacement.
        if ($couvertureEnvoyee !== null && $couvertureEnvoyee !== $couvertureActuelle) {
            $couverture = $couvertureEnvoyee;
        }

        if ($couverture === null) {
            foreach ($galerie as $image) {
                if ($this->estImageTeleversee($image) || $this->estUrlImage($image)) {
                    $couverture = $image;
                    break;
                }
            }
        }

        $images = $couverture === null ? $galerie : [$couverture, ...$galerie];

        return [
            'couverture' => $couverture,
            'images' => array_slice(array_values(array_unique($images)), 0, $max),
        ];
    }

    /**
     * Supprime les fichiers téléversés qui ne figurent pas parmi les images conservées.
     *
     * @param list<?string> $candidates
     * @param list<?string> $conservees
     */
    public function supprimerInutilisees(array $candidates, array $conservees): void
    {
        foreach (array_unique($candidates) as $chemin) {
            if (!in_array($chemin, $conservees, true)) {
                $this->supprimer($chemin);
            }
        }
    }

    private function messageErreurUpload(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'L’image ne doit pas dépasser 4 Mo.',
            UPLOAD_ERR_PARTIAL => 'Le fichier n’a été téléversé que partiellement.',
            UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE => 'Impossible d’enregistrer l’image sur le serveur.',
            UPLOAD_ERR_EXTENSION => 'Le téléversement a été bloqué par une extension PHP.',
            default => 'Une erreur est survenue lors du téléversement.',
        };
    }

    /**
     * @param mixed $files
     * @return list<array{name:string,type:string,tmp_name:string,error:int,size:int}>
     */
    public function normaliserFichiersMultiples(mixed $files): array
    {
        if (!is_array($files) || !isset($files['name'])) {
            return [];
        }

        if (!is_array($files['name'])) {
            if (($files['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                return [];
            }
            return [[
                'name' => (string) ($files['name'] ?? ''),
                'type' => (string) ($files['type'] ?? ''),
                'tmp_name' => (string) ($files['tmp_name'] ?? ''),
                'error' => (int) ($files['error'] ?? UPLOAD_ERR_NO_FILE),
                'size' => (int) ($files['size'] ?? 0),
            ]];
        }

        $out = [];
        foreach (array_keys($files['name']) as $i) {
            $error = (int) (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE));
            if ($error === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $out[] = [
                'name' => (string) ($files['name'][$i] ?? ''),
                'type' => (string) ($files['type'][$i] ?? ''),
                'tmp_name' => (string) ($files['tmp_name'][$i] ?? ''),
                'error' => $error,
                'size' => (int) ($files['size'][$i] ?? 0),
            ];
        }

        return $out;
    }

    /**
     * @param list<array{name:string,type:string,tmp_name:string,error:int,size:int}> $fichiers
     * @param list<string> $existantes
     * @return array{images:list<string>, televersees:list<string>, errors:list<string>}
     */
    public function traiterGalerie(array $fichiers, string $urlsTexte, array $existantes = [], int $max = 7): array
    {
        $images = array_values(array_filter(array_map('trim', $existantes), fn($v) => $v !== ''));
        $televersees = [];
        $errors = [];

        foreach (preg_split('/\r\n|\r|\n/', $urlsTexte) ?: [] as $ligne) {
            $url = trim($ligne);
            if ($url === '') {
                continue;
            }
            if (!$this->estUrlImage($url)) {
                $errors[] = "URL d'image invalide : " . $url;
                continue;
            }
            $images[] = $url;
        }

        foreach ($fichiers as $fichier) {
            $result = $this->upload($fichier, false);
            if (!empty($result['errors'])) {
                foreach ($result['errors'] as $msgs) {
                    foreach ((array) $msgs as $msg) {
                        $errors[] = (string) $msg;
                    }
                }
                continue;
            }
            if (is_string($result['image']) && $result['image'] !== '') {
                $images[] = $result['image'];
                $televersees[] = $result['image'];
            }
        }

        $images = array_values(array_unique($images));
        if (count($images) > $max) {
            $errors[] = "Vous pouvez ajouter au maximum {$max} images par salle.";
            $images = array_slice($images, 0, $max);
        }

        return ['images' => $images, 'televersees' => $televersees, 'errors' => $errors];
    }
}
