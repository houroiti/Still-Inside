<?php
// Crée un compte du back-office, ou change son mot de passe s'il existe déjà.
// À lancer UNIQUEMENT dans le terminal, depuis la racine du projet :
//   php scripts/creer_admin.php ton_identifiant

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../includes/db.php';

$identifiant = trim($argv[1] ?? '');
if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $identifiant)) {
    exit("Usage : php scripts/creer_admin.php identifiant\n(3 à 50 caractères : lettres, chiffres, . _ -)\n");
}

// Lit le mot de passe sans l'afficher à l'écran
function lire_mot_de_passe(string $question): string
{
    echo $question;
    shell_exec('stty -echo 2>/dev/null');
    $mot_de_passe = rtrim((string) fgets(STDIN), "\r\n");
    shell_exec('stty echo 2>/dev/null');
    echo PHP_EOL;
    return $mot_de_passe;
}

$mot_de_passe = lire_mot_de_passe('Mot de passe (12 caractères minimum) : ');
if (mb_strlen($mot_de_passe) < 12) {
    exit("Mot de passe trop court : 12 caractères minimum.\n");
}
if (lire_mot_de_passe('Confirme le mot de passe : ') !== $mot_de_passe) {
    exit("Les deux mots de passe ne correspondent pas.\n");
}

// password_hash ajoute un « sel » aléatoire et hache le mot de passe :
// même nous, on ne peut pas retrouver le mot de passe à partir de ce qui est stocké
$hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

$req = db()->prepare(
    'INSERT INTO admins (identifiant, mot_de_passe) VALUES (?, ?)
     ON DUPLICATE KEY UPDATE mot_de_passe = VALUES(mot_de_passe)'
);
$req->execute([$identifiant, $hash]);

echo $req->rowCount() === 1
    ? "Compte « $identifiant » créé.\n"
    : "Mot de passe de « $identifiant » mis à jour.\n";
