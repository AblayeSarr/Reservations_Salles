# Architecture du projet ReservationSalles

Ce document présente l'organisation du projet, justifie les choix effectués et analyse les notions d'architecture utilisées. Pour chaque notion : classes concernées, rôle, avantage, limite ou risque, extrait du projet.

## 1. Vue d'ensemble

```text
Navigateur → public/index.php → Application → FastRoute → Contrôleur
Contrôleur → Validateur → DTO → Service → Repository → Eloquent → MySQL
Contrôleur → ResponseStrategy → ViewRenderer → templates/ → réponse HTTP
```

PHP-DI construit tous ces objets à partir de `config/container.php`.

## 2. Justification de l'arborescence

| Dossier | Contenu | Pourquoi le séparer |
| --- | --- | --- |
| `config/` | Environnement, connexion, conteneur | Seul endroit qui lit l'environnement ; aucune classe de `src/` n'appelle `getenv()` |
| `database/` | Migrations, `migrate.php`, `seed.php` | Le schéma évolue indépendamment du code applicatif |
| `public/` | `index.php` et CSS | Seul dossier exposé par le serveur web : le code et `.env` restent inaccessibles |
| `routes/` | Table des routes | Les URL se lisent en un seul endroit, sans logique |
| `src/Controller/` | Traduction HTTP ↔ application | Ne contient ni requête ORM ni règle de disponibilité |
| `src/DTO/` | Données typées | Les services ne reçoivent jamais `$_POST` |
| `src/Exception/` | Échecs métier nommés | Distingue un refus métier d'une panne |
| `src/Factory/` | Construction du modèle `Reservation` | Le service ignore comment le modèle est rempli |
| `src/Middleware/` | Contrôles exécutés avant l'action | L'accès et le CSRF sont vérifiés une seule fois, hors des contrôleurs |
| `src/Model/` | Modèles Eloquent | Correspondance objet ↔ table |
| `src/Repository/` | Accès aux données | Isole Eloquent derrière des interfaces |
| `src/Response/` | Choix du format HTML ou JSON | Le contrôleur ne dépend pas du format |
| `src/Security/` | Session de connexion et jeton CSRF | Isole la manipulation de la session liée à la sécurité |
| `src/Service/` | Règles métier | Testables sans HTTP ni MySQL |
| `src/Validation/` | Contrôles de forme | Réutilisables et testables seuls |
| `src/View/` | Rendu des templates | Un seul endroit inclut les fichiers PHP de vue |
| `templates/` | HTML | Présentation uniquement |
| `tests/` | `Unit/` et `Integration/` | Les tests rapides sont séparés de ceux qui utilisent une base |

## 3. Modèle de données

Diagramme : `docs/class-diagram.png` (source : `docs/class-diagram.puml`).

Une `Salle` possède zéro ou plusieurs `Reservation` ; une `Reservation` appartient à une seule `Salle`. L'association devient la clé étrangère `reservations.salle_id`.

```text
salles(id, nom, batiment, capacite, type, active, created_at, updated_at)
utilisateurs(id, nom, email, mot_de_passe, role, created_at, updated_at)
reservations(id, #salle_id, responsable, email, motif, date_debut, date_fin, statut, created_at, updated_at)
```

## 4. Validation de forme et règles métier

| Contrôle | Emplacement |
| --- | --- |
| Champs obligatoires, longueurs, email, format des dates | `ReservationValidator` |
| Salle existante et active | `CreerReservationService` |
| Début avant fin, de 30 minutes à quatre heures, entre 8 h et 20 h, début dans le futur | `CreerReservationService` |
| Absence de chevauchement | Décision dans `CreerReservationService`, recherche dans `ReservationRepository` |

# Analyse des notions

## 1. MVC

* **Classes concernées :** `Salle`, `Reservation` (modèles) ; `templates/`, `ViewRenderer` (vues) ; `SalleController`, `ReservationController`, `HomeController` (contrôleurs).
* **Rôle :** Séparer les données, leur affichage et le traitement de la requête.
* **Avantage :** Une page peut changer d'apparence sans toucher aux règles de réservation.
* **Limite ou risque :** MVC ne dit pas où placer les règles métier. Sans couche service, elles finissent dans les contrôleurs.

Extrait de `src/Controller/SalleController.php` :

```php
public function index(): void
{
    $page = filter_var($_GET['page'] ?? null, FILTER_VALIDATE_INT) ?: 1;

    $this->render('salle/index', [
        'pagination' => $this->salleRepository->paginate($page, self::PAR_PAGE),
    ]);
}
```

## 2. Front Controller

* **Classes concernées :** `public/index.php`, `Application`.
* **Rôle :** Faire passer toutes les requêtes par un unique point d'entrée.
* **Avantage :** Session, conteneur et gestion des erreurs sont initialisés une seule fois.
* **Limite ou risque :** Une erreur dans ce fichier rend tout le site indisponible ; il doit donc rester très court.

Extrait de `public/index.php` :

```php
$container = $builder->build();
$application = $container->get(Application::class);
$application->run();
```

## 3. Router

* **Classes concernées :** `routes/web.php`, `FastRoute\Dispatcher`, `Application`.
* **Rôle :** Associer une méthode et un chemin HTTP à un handler. `Application` interprète ensuite le résultat : 404, 405 avec `Allow`, ou exécution.
* **Avantage :** Les URL sont déclaratives et `{id:\d+}` écarte d'emblée les identifiants non numériques.
* **Limite ou risque :** Le nom de la méthode est une chaîne : une faute de frappe n'apparaît qu'à l'exécution.

Extrait de `routes/web.php` :

```php
$r->addRoute('GET', '/reservations/{id:\d+}', [ReservationController::class, 'show']);
```

## 4. Validator

* **Classes concernées :** `ValidatorInterface`, `SalleValidator`, `ReservationValidator`, `ValidationResult`.
* **Rôle :** Contrôler la forme des données HTTP avec Respect\Validation et retourner toutes les erreurs, champ par champ.
* **Avantage :** Le formulaire affiche toutes les erreurs en une fois, et aucune donnée brute n'atteint les services.
* **Limite ou risque :** Des données bien formées peuvent rester refusées par le métier : la validation ne remplace pas le service.

Extrait de `src/Validation/ReservationValidator.php` :

```php
'responsable' => v::stringType()->length(2, 120),
'email' => v::stringType()->email()->length(null, 255),
'motif' => v::stringType()->length(5, 255),
```

## 5. DTO

* **Classes concernées :** `CreerSalleDTO`, `CreerReservationDTO` et leurs builders.
* **Rôle :** Transporter des données validées et typées entre le contrôleur et le service.
* **Avantage :** Le service reçoit des `int` et des `DateTimeImmutable`, jamais un tableau au contenu incertain.
* **Limite ou risque :** Chaque nouveau champ doit être ajouté au DTO, au builder et au modèle.

Extrait de `src/Controller/ReservationController.php` :

```php
$dto = CreerReservationDTO::builder()
    ->salleId($validatedData['salle_id'])
    ->responsable($validatedData['responsable'])
    // ...
    ->dateDebut(new \DateTimeImmutable($validatedData['date_debut']))
```

## 6. ORM

* **Classes concernées :** `Capsule\Manager` (`config/database.php`), `Salle`, `Reservation`.
* **Rôle :** Faire correspondre les tables à des objets PHP et générer le SQL.
* **Avantage :** Requêtes préparées, conversions de types et relations sont fournies par la bibliothèque.
* **Limite ou risque :** Il peut masquer des requêtes répétées (problème N+1). Ici, `with('salle')` charge les salles en une seule requête supplémentaire.

Extrait de `src/Repository/ReservationRepository.php` :

```php
$query = Reservation::query()
    ->with('salle')
    ->orderByDesc('date_debut');
```

## 7. Active Record

* **Classes concernées :** `Salle`, `Reservation` (héritent de `Model`).
* **Rôle :** Un objet représente une ligne et sait se lire et s'enregistrer lui-même.
* **Avantage :** Très peu de code pour les opérations courantes.
* **Limite ou risque :** Le modèle est lié à la base, et `save()` est accessible partout. Dans ce projet, seuls les repositories l'appellent.

Extrait de `src/Model/Salle.php` :

```php
public function reservations(): HasMany
{
    return $this->hasMany(Reservation::class);
}
```

## 8. Repository

* **Classes concernées :** `SalleRepositoryInterface`, `ReservationRepositoryInterface` et leurs implémentations Eloquent `SalleRepository`, `ReservationRepository`.
* **Rôle :** Regrouper les accès aux données derrière un contrat.
* **Avantage :** Les tests unitaires remplacent MySQL par `FakeReservationRepository`.
* **Limite ou risque :** C'est une couche de plus au-dessus d'Eloquent, discutable pour un très petit projet. L'abstraction est partielle, car les méthodes retournent des modèles Eloquent.

Extrait de `src/Repository/ReservationRepository.php` :

```php
return Reservation::query()
    ->where('salle_id', $salleId)
    ->where('statut', Reservation::STATUT_CONFIRMEE)
    ->where('date_debut', '<', $dateFin)
    ->where('date_fin', '>', $dateDebut)
    ->first();
```

## 9. Service

* **Classes concernées :** `CreerReservationService`, `AnnulerReservationService`.
* **Rôle :** Exécuter un cas d'utilisation en appliquant les règles métier.
* **Avantage :** Les règles sont au même endroit, indépendantes de HTTP, et testées sans base.
* **Limite ou risque :** La recherche de conflit et l'enregistrement sont deux étapes distinctes : deux requêtes strictement simultanées pourraient passer toutes les deux. Une transaction avec verrou corrigerait ce cas (bonus non réalisé).

Extrait de `src/Service/CreerReservationService.php` :

```php
if ($reservationExistante !== null) {
    throw new SalleIndisponibleException(
        'La salle est indisponible pendant cette période.'
    );
}
```

## 10. Injection par constructeur

* **Classes concernées :** Tous les contrôleurs et services, `Application`, `HtmlResponseStrategy`.
* **Rôle :** Recevoir ses dépendances au lieu de les créer.
* **Avantage :** Les besoins d'une classe se lisent dans sa signature et se remplacent dans les tests.
* **Limite ou risque :** Un constructeur qui s'allonge signale une classe trop chargée : `ReservationController` en reçoit déjà sept.

Extrait de `src/Service/CreerReservationService.php` :

```php
public function __construct(
    private SalleRepositoryInterface $salleRepository,
    private ReservationRepositoryInterface $reservationRepository,
    private ReservationFactoryInterface $reservationFactory
) {
}
```

## 11. Conteneur d'injection

* **Classes concernées :** `config/container.php`, `DI\ContainerBuilder`.
* **Rôle :** Construire le graphe d'objets à partir de définitions.
* **Avantage :** Le câblage est centralisé ; changer d'implémentation se fait sur une ligne.
* **Limite ou risque :** Transmis aux classes, il deviendrait un Service Locator qui cache les dépendances. `Application` ne reçoit donc qu'une fonction capable de résoudre un contrôleur.

Extrait de `config/container.php` :

```php
function (string $controllerClass) use ($container): object {
    return $container->get($controllerClass);
},
```

## 12. Autowiring

* **Classes concernées :** Services, validateurs, repositories et contrôleurs déclarés avec `autowire()`.
* **Rôle :** Laisser PHP-DI déduire les dépendances à partir des types du constructeur.
* **Avantage :** Ajouter une dépendance typée ne demande aucune configuration.
* **Limite ou risque :** Impossible de deviner une implémentation d'interface ou une valeur scalaire : il faut alors une définition explicite ou une factory.

Extrait de `config/container.php` :

```php
SalleRepositoryInterface::class => autowire(SalleRepository::class),
SalleValidator::class => autowire(SalleValidator::class),
```

## 13. Inversion de contrôle

* **Classes concernées :** PHP-DI, `Application`, contrôleurs.
* **Rôle :** Confier à l'infrastructure la création des objets et l'appel du code applicatif.
* **Avantage :** Un contrôleur ne sait ni qui le crée ni quand il est appelé, ce qui réduit le couplage.
* **Limite ou risque :** Le déroulement est moins visible : il faut connaître le conteneur et le routeur pour suivre une requête.

Extrait de `src/Application.php` :

```php
$controller = ($this->controllerResolver)($controllerClass);

$controller->$method(...array_map('intval', array_values($vars)));
```

## 14. SOLID — S : responsabilité unique

* **Classes concernées :** `ReservationValidator`, `CreerReservationService`, `ReservationRepository`, `ViewRenderer`.
* **Rôle :** Donner à chaque classe une seule raison de changer.
* **Avantage :** Modifier la durée maximale ne concerne que le service.
* **Limite ou risque :** Poussé trop loin, le principe multiplie les petites classes. À l'inverse, `HomeController` calcule encore lui-même les statistiques du tableau de bord.

Extrait de `src/Service/CreerReservationService.php` :

```php
public const DUREE_MAX_HEURES = 4;
```

## 15. SOLID — O : ouvert/fermé

* **Classes concernées :** `ResponseStrategyInterface`, `HtmlResponseStrategy`, `JsonResponseStrategy`.
* **Rôle :** Ajouter un comportement sans modifier le code qui l'utilise.
* **Avantage :** Un nouveau format de réponse ne change aucun contrôleur.
* **Limite ou risque :** Prévoir des extensions inutiles complique le code ; le conteneur doit tout de même déclarer la nouvelle stratégie.

Extrait de `config/container.php` :

```php
$strategies = [
    'html' => $html,
    'json' => $json,
];
```

## 16. SOLID — L : substitution de Liskov

* **Classes concernées :** `ReservationRepository` et `FakeReservationRepository`, `SalleRepository` et `FakeSalleRepository`.
* **Rôle :** Pouvoir remplacer une implémentation par une autre sans casser l'appelant.
* **Avantage :** Le service fonctionne à l'identique avec Eloquent ou avec une doublure.
* **Limite ou risque :** PHP vérifie les signatures, pas le comportement : une doublure trop simple peut masquer un défaut. Les tests d'intégration complètent donc les tests unitaires.

Extrait de `tests/Unit/CreerReservationServiceTest.php` :

```php
$service = new CreerReservationService(
    new FakeSalleRepository(),
    new FakeReservationRepository(),
    new FakeReservationFactory()
);
```

## 17. SOLID — I : ségrégation des interfaces

* **Classes concernées :** `ValidatorInterface`, `SalleRepositoryInterface`, `ReservationRepositoryInterface`, `ReservationFactoryInterface`.
* **Rôle :** Proposer de petits contrats ciblés plutôt qu'une interface générale.
* **Avantage :** Une classe n'implémente que ce qui la concerne.
* **Limite ou risque :** `ReservationRepositoryInterface` réunit lecture et écriture : `HomeController` dépend de méthodes d'écriture qu'il n'utilise pas.

Extrait de `src/Validation/ValidatorInterface.php` :

```php
interface ValidatorInterface
{
    public function validate(array $data): ValidationResult;
}
```

## 18. SOLID — D : inversion des dépendances

* **Classes concernées :** `CreerReservationService`, `AnnulerReservationService`, interfaces de repository.
* **Rôle :** Faire dépendre le métier d'abstractions, et non de l'infrastructure.
* **Avantage :** Changer la persistance ne modifie pas les services.
* **Limite ou risque :** Une interface sans seconde implémentation est un coût ; ici, les doublures de test la justifient. Les services manipulent toutefois encore le modèle Eloquent `Reservation`.

Extrait de `src/Service/AnnulerReservationService.php` :

```php
public function __construct(
    private ReservationRepositoryInterface $reservationRepository
) {
}
```

# Bonus réalisés

## Authentification et rôles

* `AuthentifierUtilisateurService` vérifie le mot de passe, stocké haché avec `password_hash()`. Après 5 échecs sur une même adresse, la connexion est bloquée jusqu'à 15 minutes (réponse 429).
* `Authentification` conserve la connexion en session et change l'identifiant de session à la connexion et à la déconnexion.
* `AccesMiddleware` applique les niveaux déclarés dans `config/acces.php`. Le compte est relu en base à chaque contrôle, et une action non déclarée est réservée aux administrateurs.
* **Limites :** pas de blocage après plusieurs échecs de connexion ; tout responsable connecté peut annuler n'importe quelle réservation.

## Protection CSRF

Chaque formulaire POST contient un jeton secret lié à la session. `CsrfMiddleware` refuse la requête (403) si le jeton est absent ou faux. Un autre site ne peut donc pas agir au nom d'un utilisateur connecté.

**Limite :** le format `RESPONSE_FORMAT=json` ne fournit pas le jeton ; il ne permet donc que la consultation.

## Pagination

Les repositories lisent uniquement la page demandée (`LIMIT` / `OFFSET`) et retournent un `PageResultat`. Le filtre par salle est conservé d'une page à l'autre et un numéro hors limites est ramené à une page existante.

## Middleware

`Application` exécute les objets `MiddlewareInterface` avant chaque action. Ajouter un contrôle ne modifie aucun contrôleur.
