# Déploiement de ReservationSalles (PaaS)

Dépôt GitHub de déploiement : `https://github.com/AblayeSarr/Reservations_Salles.git`

## Déploiement sans fichier `.env`

Aucun fichier `.env` n’est nécessaire : `.env` est exclu du dépôt et de l’image Docker,
et `config/env.php` lit directement les variables d’environnement (`safeLoad()`).
Toutes les valeurs sont fournies par la plateforme (Render / Fly.io / Railway) ou par
les variables du shell pour Docker Compose :

```bash
# Docker local sans .env (valeurs par défaut, surchargeables)
APP_PORT=8100 docker compose up -d --build

# Ou avec vos propres secrets, toujours sans .env
DB_DATABASE=reservation_salles DB_USERNAME=reservebd DB_PASSWORD=mon-secret \
DB_ROOT_PASSWORD=mon-root APP_PORT=8100 docker compose up -d --build
```

Sur PaaS, renseigner uniquement les variables du tableau ci-dessous dans l’interface
de la plateforme (ou via `fly secrets set` / `railway variables set`) ; `render.yaml`,
`fly.toml` et `railway.json` fournissent déjà le reste.

L’application est une image Docker PHP 8.3 autonome : point d’entrée `public/index.php`,
serveur HTTP sur `$PORT` (8000 par défaut), vérification de santé `GET /health`,
migrations et seed **idempotents** exécutés automatiquement au démarrage.

> Le serveur HTTP intégré de PHP suffit pour un déploiement PaaS de taille modérée
> (une instance). Pour un trafic élevé, remplacer le `CMD` par PHP-FPM + Nginx/Apache
> avec `DocumentRoot` sur `public/` et réécriture vers `public/index.php`.

## 1. Pré-requis

- Une base **MySQL 8** managée (Render MySQL, Railway MySQL, Aiven, etc.) avec :
  - une base de données dédiée (`utf8mb4`),
  - un utilisateur disposant des droits `SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, DROP` sur cette base,
  - si la base exige TLS : le certificat d’autorité du fournisseur (chemin dans le conteneur, par exemple `/etc/ssl/certs/ca-certificates.crt` ou un fichier ajouté au dépôt).
- Un **volume persistant** monté sur `/var/www/html/public/assets/salles` pour ne pas perdre les photos téléversées par les administrateurs (les images livrées dans `public/assets/` sont, elles, embarquées dans l’image).

## 2. Variables d’environnement

| Variable | Valeur en production | Description |
| --- | --- | --- |
| `APP_ENV` | `production` | Environnement |
| `APP_DEBUG` | `false` | Masque les détails des erreurs 500 |
| `RESPONSE_FORMAT` | `html` | Format de réponse |
| `PORT` | `8000` | Port interne (défini par la plateforme) |
| `DB_DRIVER` | `mysql` | Pilote PDO |
| `DB_HOST` | hôte MySQL | Fourni par la base managée |
| `DB_PORT` | `3306` | Port MySQL |
| `DB_DATABASE` | nom de la base | Fourni par la base managée |
| `DB_USERNAME` | utilisateur | Fourni par la base managée |
| `DB_PASSWORD` | mot de passe | Secret |
| `DB_SSL_CA` *(optionnel)* | chemin CA | Active TLS vers la base |
| `DB_SSL_VERIFY` *(optionnel)* | `true` | Vérification du certificat serveur |

> Ne **jamais** committer `.env`. Les secrets sont à définir dans les variables d’environnement de la plateforme (`.env.example` est le modèle).

## 3. Déploiement par plateforme

### Render

1. Créer une base **MySQL** managée dans Render (ou utiliser une base externe) et récupérer `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
2. `New +` → **Blueprint** → sélectionner ce dépôt : `render.yaml` crée le service Docker avec `healthCheckPath: /health`.
3. Dans l’onglet **Environment**, renseigner les 4 variables `DB_*` (`sync: false`) et, si requis, `DB_SSL_CA`.
4. *(Recommandé, offre payante)* Ajouter un **Disk** monté sur `/var/www/html/public/assets/salles` pour conserver les photos téléversées ; sans disque, privilégier les URLs d’images dans la galerie.
5. Déployer. Au démarrage, `docker/entrypoint.sh` applique les migrations (`001` → `006`) et le seed de salles.
6. Créer le compte administrateur (ci-dessous), puis ouvrir l’URL `https://<service>.onrender.com`.

### Fly.io

```bash
fly launch --no-deploy        # utilise fly.toml / Dockerfile
fly volumes create uploads --size 1 --region cdg
fly secrets set DB_HOST=... DB_DATABASE=... DB_USERNAME=... DB_PASSWORD=...
fly deploy
```

Le volume `uploads` est monté sur `/var/www/html/public/assets/salles` par `fly.toml`.

### Railway

1. `New Project` → **Deploy from GitHub repo** → `railway.json` détecte le `Dockerfile` et le healthcheck `/health`.
2. Ajouter un plugin **MySQL** et le lier au service (ou fournir une base externe via `DB_*`).
3. Ajouter un **Volume** sur `/var/www/html/public/assets/salles` dans les réglages du service.
4. Ouvrir l’URL Railway générée, ou ajouter un domaine custom.

## 4. Créer le compte administrateur

Après le premier démarrage (base vide) :

```bash
# Render (Shell)
php database/creer_utilisateur.php "Administrateur" admin@universite.sn administrateur

# Fly.io
fly ssh console -C 'php database/creer_utilisateur.php "Administrateur" admin@universite.sn administrateur'

# Railway (CLI)
railway run php database/creer_utilisateur.php "Administrateur" admin@universite.sn administrateur
```

Le mot de passe (8 caractères minimum) est demandé en entrée. Sans le dernier argument, le compte créé est `responsable`.

## 5. Vérification après déploiement

- `GET /health` → `{"status":"ok"}` (HTTP 200)
- `GET /` → accueil, `GET /catalogue` → catalogue avec visuels
- `GET /connexion` → connexion avec le compte administrateur
- `GET /admin`, `/salles`, `/utilisateurs` → accessibles uniquement à l’administrateur
- Création d’une salle avec galerie photos (3 à 7 images) → les fichiers téléversés persistent dans le volume monté
- En HTTPS, les cookies de session sont marqués `Secure` (détection de `X-Forwarded-Proto`)

## 6. Développement / test local avec le même conteneur

```bash
# Aucun .env : les variables sont passées au lancement (ou laissées à leurs défauts)
APP_PORT=8100 docker compose up -d --build
docker compose exec app php database/creer_utilisateur.php "Administrateur" admin@universite.sn administrateur
```

L’application est alors disponible sur `http://localhost:8000` et phpMyAdmin sur `http://localhost:8081`.
