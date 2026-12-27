# Changelog

Toutes les modifications importantes du projet **ReservationSalles** sont documentées dans ce fichier.

---

## [Unreleased]

### Ajouté

* Bonus : authentification, rôle administrateur, protection CSRF, middlewares et pagination des listes.
* Réservations possibles de 8 h à 20 h, pour 30 minutes au minimum.
* Connexion limitée à 5 échecs par adresse sur 15 minutes (table `tentatives_connexion`).
* Table `utilisateurs` et script `database/creer_utilisateur.php`.
* `database/migrate.php`, relançable sans erreur (remplace `config/migrate.php`, dont le chemin était incorrect).
* `src/View/ViewRenderer` pour le rendu des templates.
* Filtrage des réservations par salle dans le repository.
* Messages de validation en français.
* Tests : dates incorrectes, erreurs multiples, durée de quatre heures, créneau voisin ou annulé, réservation inconnue.
* `ARCHITECTURE.md` : analyse complète des notions demandées.

### Modifié

* Handlers de routes au format `[Controller::class, 'action']`.
* Les tests d'intégration utilisent SQLite en mémoire et non plus la base MySQL.
* Diagramme de classes complété.

### Corrigé

* Le formulaire de modification d'une salle envoyait vers `/salles/0/edit`.
* Une réservation inconnue renvoyait 500 au lieu de 404.
* Les dates incorrectes étaient acceptées par le validateur.
* Le responsable était limité à 100 caractères au lieu de 120.
* Une capacité comme `12abc` était acceptée.
* Le test « salle inactive » vérifiait en réalité une salle inexistante.
* Les variables d'environnement du système sont prises en compte en priorité.
* Docker : l'application se connecte au service `db`.
* Render : `plan: free` explicite, et création du compte administrateur possible sans Shell.
* Le nom et l'email d'une réservation ne sont visibles que par son auteur et les administrateurs.
* La redirection après connexion ne peut plus mener vers un autre site.
* Une modification de salle refusée ne supprime plus la photo existante.
* Le seed ne recrée plus les salles initiales qui ont été renommées.
* Les photos entre 2 et 4 Mo ne sont plus refusées, et un envoi trop lourd affiche un message clair.
* Les photos décochées sont bien retirées, y compris la couverture ou toutes les photos à la fois.
* Alertes de sécurité corrigées dans `nesbot/carbon` (3.17.0) et `vlucas/phpdotenv` (5.8.1).
* Docker : Apache remplace le serveur de test de PHP, qui se bloquait dès que plusieurs pages étaient demandées à la fois.
* Un formulaire expiré est rouvert avec un message au lieu d'une page 403, et un double clic ne l'envoie plus deux fois.
* Deux demandes simultanées ne peuvent plus réserver le même créneau.

---

## [v1.0.0] - Version finale

### Modifié

* Finalisation de l'interface web.
* Gestion des erreurs.

**Commit :** `ba8b100`
**Message :** `feat: finaliser l'interface web et la gestion des erreurs`

---

## [v0.12.0] - Tests unitaires et d'intégration

### Ajouté

* Ajout des tests unitaires.
* Ajout des tests d'intégration.

**Commit :** `ebc3120`
**Message :** `test: ajouter les tests unitaires et d'integration`

---

## [v0.11.0] - Injection de dépendances

### Ajouté

* Configuration de PHP-DI.
* Mise en place de l'injection de dépendances.

**Commit :** `625f368`
**Message :** `feat: configurer PHP-DI`

---

## [v0.10.0] - Routage et tableau de bord

### Ajouté

* Finalisation du système de routage.
* Finalisation du tableau de bord.

**Commit :** `fb2356c`
**Message :** `feat: finaliser le routage et le tableau de bord`

---

## [v0.9.0] - Interface web et contrôleurs

### Ajouté

* Ajout de l'interface web.
* Ajout des contrôleurs.

**Commit :** `fab8422`
**Message :** `feat: ajouter l'interface web et les contrôleurs`

---

## [v0.8.0] - Services métier

### Ajouté

* Implémentation des services métier.

**Commit :** `f025143`
**Message :** `feat: implement business services`

---

## [v0.7.0] - Repositories et interfaces

### Ajouté

* Ajout des repositories.
* Ajout des interfaces des repositories.

**Commit :** `d615232`
**Message :** `feat: ajouter les repositories et leurs interfaces`

---

## [v0.6.0] - DTO de création

### Ajouté

* Ajout des DTO de création.

**Commit :** `bcae268`
**Message :** `feat: ajouter les DTO de creation`

---

## [v0.5.0] - Validation

### Ajouté

* Ajout de la validation des salles et des réservations.

**Commit :** `ef8348d`
**Message :** `feat: ajouter la validation des salles et reservations`

---

## [v0.4.0] - Données initiales

### Ajouté

* Ajout des données initiales.

**Commit :** `35973a0`
**Message :** `feat: ajouter les donnees initiales`

---

## [v0.3.0] - Modèles Eloquent

### Ajouté

* Ajout des modèles Eloquent.

**Commit :** `dbdef4b`
**Message :** `feat: ajouter les modèles Eloquent`

---

## [v0.2.0] - Eloquent et base de données

### Ajouté

* Configuration d'Eloquent.
* Configuration de la base de données.

**Commit :** `cb529a3`
**Message :** `feat: configurer Eloquent et la base de données`

---

## [v0.1.0] - Composer

### Ajouté

* Documentation des réponses de l'étape Composer.

**Commit :** `07fbf51`
**Message :** `docs: documenter les réponses de l'étape Composer`

---

## [v0.0.0] - Initialisation

### Ajouté

* Initialisation du projet **ReservationSalles**.

**Commit :** `9088038`
**Message :** `init: initialisation du projet ReservationSalles`

---

## Historique complémentaire

Certains commits intermédiaires ne correspondent pas directement à un tag de version :

| Commit    | Message                                               |
| --------- | ----------------------------------------------------- |
| `6d4524e` | `chore: configurer Composer et l'autoloading`         |
| `66debc6` | `feat: ajouter le routage HTTP`                       |
| `722bd07` | `feat: ajouter le service de réservation`             |
| `505259c` | `feat: ajouter les DTO de creation`                   |
| `7422a67` | Merge commit `bcae268` into `feature/07-repositories` |
| `df85849` | `docs: ajouter les questions de l'étape 8`            |

---

## Versions

| Version    | Commit    | Fonctionnalité                       |
| ---------- | --------- | ------------------------------------ |
| v0.0.0     | `9088038` | Initialisation du projet             |
| v0.1.0     | `07fbf51` | Composer                             |
| v0.2.0     | `cb529a3` | Eloquent et base de données          |
| v0.3.0     | `dbdef4b` | Modèles Eloquent                     |
| v0.4.0     | `35973a0` | Données initiales                    |
| v0.5.0     | `ef8348d` | Validation                           |
| v0.6.0     | `bcae268` | DTO de création                      |
| v0.7.0     | `d615232` | Repositories et interfaces           |
| v0.8.0     | `f025143` | Services métier                      |
| v0.9.0     | `fab8422` | Interface web et contrôleurs         |
| v0.10.0    | `fb2356c` | Routage et tableau de bord           |
| v0.11.0    | `625f368` | Injection de dépendances             |
| v0.12.0    | `ebc3120` | Tests unitaires et d'intégration     |
| Unreleased | `ba8b100` | Interface web et gestion des erreurs |

---
