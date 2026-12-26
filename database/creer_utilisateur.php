<?php

declare(strict_types=1);

// Usage : php database/creer_utilisateur.php "Awa Ndiaye" awa@universite.sn [responsable|administrateur]
// Le mot de passe est demandé ensuite : il n'apparaît donc pas dans l'historique du terminal.

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Model\Utilisateur;
use App\Repository\UtilisateurRepository;
use Respect\Validation\Validator as v;

$echec = static function (string $message): never {
    fwrite(STDERR, $message . PHP_EOL);

    exit(1);
};

$nom = trim($argv[1] ?? '');
$email = trim($argv[2] ?? '');
$role = $argv[3] ?? Utilisateur::ROLE_RESPONSABLE;
$roles = [Utilisateur::ROLE_RESPONSABLE, Utilisateur::ROLE_ADMINISTRATEUR];

if (!v::length(2, 120)->validate($nom) || !v::email()->validate($email) || !in_array($role, $roles, true)) {
    $echec('Usage : php database/creer_utilisateur.php "Nom" email [' . implode('|', $roles) . ']');
}

$terminal = stream_isatty(STDIN);

fwrite(STDOUT, 'Mot de passe (8 caractères minimum) : ');

if ($terminal) {
    shell_exec('stty -echo');
}

$motDePasse = rtrim((string) fgets(STDIN), "\r\n");

if ($terminal) {
    shell_exec('stty echo');
}

fwrite(STDOUT, PHP_EOL);

if (mb_strlen($motDePasse) < 8) {
    $echec('Le mot de passe doit contenir au moins 8 caractères.');
}

try {
    require dirname(__DIR__) . '/config/database.php';

    $repository = new UtilisateurRepository();

    if ($repository->findByEmail($email) !== null) {
        $echec('Un compte existe déjà avec cette adresse.');
    }

    $utilisateur = new Utilisateur(['nom' => $nom, 'email' => $email]);
    $utilisateur->mot_de_passe = password_hash($motDePasse, PASSWORD_DEFAULT);
    $utilisateur->role = $role;

    $repository->save($utilisateur);
} catch (\PDOException $exception) {
    $echec('Erreur de base de données : ' . $exception->getMessage());
}

echo "Compte créé : {$email} ({$role})" . PHP_EOL;
