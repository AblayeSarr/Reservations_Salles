#!/bin/sh
set -eu

PORT="${PORT:-8000}"

# Les photos téléversées sont stockées dans ce dossier : le montage d'un volume
# persistant est recommandé en PaaS (voir DEPLOY.md).
mkdir -p /var/www/html/public/assets/salles

# La base managée peut mettre quelques secondes à accepter les connexions.
tentatives=0
until php database/migrate.php; do
    tentatives=$((tentatives + 1))
    if [ "$tentatives" -ge 15 ]; then
        echo "Impossible de joindre la base de données après 15 tentatives." >&2
        exit 1
    fi
    echo "Base non prête, nouvelle tentative dans 3s ($tentatives/15)..." >&2
    sleep 3
done

# Ne crée les salles initiales que si la base n'en contient aucune.
php database/seed.php

echo "Démarrage de l'application sur 0.0.0.0:${PORT}"
exec php -S "0.0.0.0:${PORT}" -t public public/index.php
