# Déploiement de ReservationSalles

Dépôt GitHub : `https://github.com/AblayeSarr/Reservations_Salles.git`

## Déploiement sans fichier `.env`

Aucun fichier `.env` n’est nécessaire ni commité. `config/env.php` lit, dans cet ordre :
1. les variables d’environnement du serveur / de la plateforme (`getenv()`, `$_ENV`),
2. à défaut, `config/secrets.php` (modèle `config/secrets.php.example`, ignoré par Git).

> **Choix retenu : Render (service web gratuit) + TiDB Cloud Starter (base MySQL-compatible
> gratuite et permanente)**. TiDB Cloud Starter offre 5 Go de stockage et 50 M de RU/mois
> sans carte bancaire ni expiration ; Render héberge le conteneur PHP sans expiration,
> avec mise en veille après 15 min d’inactivité (réveil en ~30–50 s).

---

## Option A — Render + TiDB Cloud Starter (gratuit, sans expiration)

### 1. Pousser le code sur GitHub

```bash
cd ~/ReservationSalles
git push -u origin main
```

Vérifier : https://github.com/AblayeSarr/Reservations_Salles contient `Dockerfile`, `render.yaml`, `public/`, `src/`, sans `.env`.

### 2. Créer la base TiDB Cloud Starter

1. Ouvrir https://tidbcloud.com/free-trial → créer un compte → **Create Cluster** → **Starter** (ex-r Serverless), région proche (ex. Frankfurt / `eu-central-1`), **MySQL compatible**.
2. Dans **Connect → Public**, cliquer **Generate Password** et **copier** :
   - `DB_HOST` : l’hôte du endpoint public (`gateway01.<region>.prod.aws.tidbcloud.com`)
   - `DB_PORT` : `4000`
   - `DB_USERNAME` : l’utilisateur avec préfixe, ex. `xxxxxxxx.root`
   - `DB_PASSWORD` : le mot de passe généré
   - `DB_DATABASE` : `test` (base par défaut) ou créer une base dédiée via le SQL editor :
     ```sql
     CREATE DATABASE reservation_salles CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```
3. **Autoriser Render** dans le pare-feu TiDB : *Connect → Firewall / IP Allow List* → **Allow All IPv4** (`0.0.0.0/0`) ou ajouter les IP de sortie Render (les IP Render sont dynamiques, « Allow All » est le plus fiable ; le mot de passe + TLS protègent la connexion).
4. **TLS obligatoire** sur le endpoint public TiDB : `render.yaml` positionne déjà `DB_SSL_CA=/etc/ssl/certs/ca-certificates.crt` (certificats Let’Encrypt/ISRG Root X1 présents dans l’image PHP).

### 3. Déployer sur Render

1. Ouvrir : **https://render.com/deploy?repo=https://github.com/AblayeSarr/Reservations_Salles.git**
2. Se connecter avec GitHub ; laisser le nom `reservations-salles-campus`, branche `main`, blueprint `render.yaml`.
3. Renseigner les **4 secrets** (`sync: false`) :

| Clé | Valeur TiDB |
| --- | --- |
| `DB_HOST` | Hôte du endpoint public |
| `DB_DATABASE` | `reservation_salles` (ou `test`) |
| `DB_USERNAME` | `xxxxxxxx.root` |
| `DB_PASSWORD` | Mot de passe généré |

4. **Deploy Web Service** → au démarrage, `docker/entrypoint.sh` applique les migrations `001`→`007` et le seed de salles.
5. Vérifier : https://reservations-salles-campus.onrender.com/health → `{"status":"ok"}`.

> Sans disque persistant sur le plan gratuit, les photos **téléversées** disparaissent au redémarrage : utiliser des **URLs d’images** dans la galerie admin (3 à 7 images), ou ajouter un Disk payant monté sur `/var/www/html/public/assets/salles`.

### 4. Créer le compte administrateur

L’onglet **Shell** de Render n’existe pas sur le plan gratuit : lancer le script depuis son
propre ordinateur, dans le dossier du projet, en le connectant à la base TiDB. À faire après le
premier déploiement, qui crée les tables.

```bash
read -rsp "Mot de passe TiDB : " DB_PASSWORD && export DB_PASSWORD
DB_DRIVER=mysql DB_HOST=<hôte TiDB> DB_PORT=4000 \
DB_DATABASE=reservation_salles DB_USERNAME=<xxxxxxxx.root> \
DB_SSL_CA=/etc/ssl/certs/ca-certificates.crt \
php database/creer_utilisateur.php "Ablaye Sarr" votre-adresse@exemple.com administrateur
unset DB_PASSWORD
```

Le premier mot de passe demandé est celui de TiDB, le second celui du nouveau compte.
Saisir un mot de passe (8 caractères min.). Puis se connecter sur `/connexion`.

### 5. Lien de déploiement

> `reservation-salles.onrender.com` appartient à un autre projet : ne pas s’y connecter.
> Si Render ajoute un suffixe au nom, utiliser l’adresse affichée dans le dashboard.

**`https://reservations-salles-campus.onrender.com`** (`/health`, `/catalogue`, `/admin`).

---

## Option B — Autres hébergements (si vous changez de plateforme)

- **Fly.io / Railway** : `fly.toml` et `railway.json` sont fournis ; associer la base **TiDB Cloud Starter** pour rester gratuit sans expiration et monter un volume sur `/var/www/html/public/assets/salles`.
- **AlwaysData Free** (0 €/mois à vie, PHP 8.3 + MariaDB, SSH, sans pub) : déployer le dépôt en SSH avec `public/` comme racine du site, `public/.htaccess` gère les URL propres, et renseigner `DB_*` via *Environment > Variables* ou `config/secrets.php`.

---

## Référence technique

L’application est une image Docker PHP 8.3 autonome : point d’entrée `public/index.php`,
serveur HTTP sur `$PORT` (8000 par défaut), vérification de santé `GET /health`,
migrations et seed **idempotents** exécutés automatiquement au démarrage par
`docker/entrypoint.sh`.

### Variables d’environnement

| Variable | Valeur (Render + TiDB) | Description |
| --- | --- | --- |
| `APP_ENV` | `production` | Environnement |
| `APP_DEBUG` | `false` | Masque les détails des erreurs 500 |
| `RESPONSE_FORMAT` | `html` | Format de réponse |
| `PORT` | `8000` | Port interne (défini par Render) |
| `DB_DRIVER` | `mysql` | Pilote PDO |
| `DB_HOST` | hôte public TiDB | Secret |
| `DB_PORT` | `4000` (`3306` pour MySQL classique) | Port de la base |
| `DB_DATABASE` | `reservation_salles` | Base créée dans TiDB |
| `DB_USERNAME` | `xxxxxxxx.root` | Utilisateur TiDB (avec préfixe) |
| `DB_PASSWORD` | mot de passe généré | Secret |
| `DB_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` | CA système (Let’s Encrypt / ISRG Root X1) |
| `DB_SSL_VERIFY` | `true` | Vérification du certificat serveur |

> Ne **jamais** committer `.env` ni `config/secrets.php`. Les secrets sont définis dans les variables d’environnement de la plateforme (`.env.example` et `config/secrets.php.example` sont les modèles).

### Vérification après déploiement

- `GET /health` → `{"status":"ok"}` (HTTP 200)
- `GET /` → accueil, `GET /catalogue` → catalogue avec visuels
- `GET /connexion` → connexion avec le compte administrateur
- `GET /admin`, `/salles`, `/utilisateurs` → accessibles uniquement à l’administrateur
- Création d’une salle avec galerie de 3 à 7 **URLs d’images** (plan gratuit sans disque persistant)
- En HTTPS, les cookies de session sont marqués `Secure` (détection de `X-Forwarded-Proto`)

`config/env.php` lit les variables d’environnement en priorité, puis `config/secrets.php`
si présent. Aucun fichier `.env` n’est requis dans le dépôt ni sur le serveur.
