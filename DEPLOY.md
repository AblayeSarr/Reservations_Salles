# Déploiement de ReservationSalles

Dépôt GitHub : `https://github.com/AblayeSarr/Reservations_Salles.git`

## Déploiement sans fichier `.env`

Aucun fichier `.env` n’est nécessaire ni commité. `config/env.php` lit, dans cet ordre :
1. les variables d’environnement du serveur / de la plateforme (`getenv()`, `$_ENV`),
2. à défaut, `config/secrets.php` (modèle `config/secrets.php.example`, ignoré par Git).

> **Gratuit et sans expiration** : Render, Fly.io et Railway ne proposent pas de
> MySQL gratuit à vie (base payante ou crédits limités). Pour un hébergement
> **0 € / mois sans date d’expiration ni mise en veille**, utiliser **AlwaysData**
> (offre Free : 1 Go SSD, PHP 8.3+, MariaDB/MySQL, SSH, sans publicité).

---

## Option A — Gratuit à vie : AlwaysData (recommandé)

### 1. Compte et base de données

1. Créer un compte sur https://www.alwaysdata.com/en/register/?p=2012 (offre **Free**, 0 €/mois, « available for life »).
2. Dans l’interface d’administration : **Environment > PHP** → choisir **PHP 8.3** ou supérieur.
3. **Databases > MariaDB/MySQL > Add** → créer une base, puis noter :
   - `DB_HOST` : `mysql-<votrecompte>.alwaysdata.net`
   - `DB_DATABASE` : `<votrecompte>_<nomdelabase>`
   - `DB_USERNAME` : `<votrecompte>`
   - `DB_PASSWORD` : le mot de passe défini pour l’utilisateur MySQL

### 2. Mettre le code en ligne (sans déploiement local)

Depuis votre PC, après avoir poussé le code sur GitHub (`git push -u origin main`) :

```bash
ssh <votrecompte>@ssh-<votrecompte>.alwaysdata.net
cd ~
git clone https://github.com/AblayeSarr/Reservations_Salles.git reservation-salles
cd reservation-salles
```

Installer les dépendances (une seule fois) : si `composer` est disponible dans le compte,
`composer install --no-dev --optimize-autoloader` ; sinon, depuis votre PC :

```bash
scp -r ~/ReservationSalles/vendor <votrecompte>@ssh-<votrecompte>.alwaysdata.net:~/reservation-salles/
```

### 3. Configurer la base (sans `.env`)

Deux façons, au choix :
- **Variables d’environnement** dans l’administration AlwaysData (**Environment > Variables**) :
  `APP_ENV=production`, `APP_DEBUG=false`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- **Ou** créer `config/secrets.php` dans le dossier du site (copier `config/secrets.php.example` et remplir les 4 valeurs `DB_*`). Ce fichier est ignoré par Git et n’est jamais publié.

### 4. Site web et réécriture d’URL

**Web > Sites > Add** :
- Type : **PHP**
- Adresse : `<votrecompte>.alwaysdata.net` (ou un sous-domaine / domaine propre)
- **Racine du site** : `/home/<votrecompte>/reservation-salles/public`

Le fichier `public/.htaccess` fourni renvoie automatiquement `/catalogue`, `/salles/4`, etc. vers `index.php`.

### 5. Migrations, seed et compte administrateur

Toujours en SSH :

```bash
cd ~/reservation-salles
php database/migrate.php
php database/seed.php
php database/creer_utilisateur.php "Ablaye Sarr" sarrablaye295@gmail.com administrateur
```

Le mot de passe (8 caractères minimum) est demandé en entrée.

### 6. URL de déploiement

`https://<votrecompte>.alwaysdata.net` (ou votre domaine) :
- `/health` → `{"status":"ok"}`
- `/catalogue`, `/connexion`, `/admin`

Les photos téléversées sont enregistrées dans `public/assets/salles/` (persistant, inclus dans le quota 1 Go ; pour plus de place, utiliser des URLs d’images dans la galerie).

---

## Option B — PaaS conteneurisé (Render / Fly.io / Railway)

L’application est une image Docker PHP 8.3 autonome : point d’entrée `public/index.php`,
serveur HTTP sur `$PORT` (8000 par défaut), vérification de santé `GET /health`,
migrations et seed **idempotents** exécutés automatiquement au démarrage.
Ces plateformes nécessitent une base MySQL payante ou des crédits limités : elles ne
conviennent pas à un hébergement gratuit sans expiration.

### 1. Pré-requis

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

## 6. Vérification de la configuration sans `.env`

`config/env.php` lit les variables d’environnement en priorité, puis `config/secrets.php`
si présent. Aucun fichier `.env` n’est requis dans le dépôt ni sur le serveur.
