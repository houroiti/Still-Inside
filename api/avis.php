<?php
require __DIR__ . '/../includes/api.php';

// Reçoit un avis envoyé par le formulaire du site.
// L'avis est enregistré « en attente » : il ne s'affiche qu'une fois validé dans le back-office.

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    repondre(405, ['erreur' => 'Méthode non autorisée']);
}

$donnees = json_decode(file_get_contents('php://input'), true);
if (!is_array($donnees)) {
    repondre(400, ['erreur' => 'JSON invalide']);
}

// Pot de miel : ce champ est caché aux visiteurs, seuls les robots le remplissent.
// On fait semblant que tout s'est bien passé pour ne pas leur donner d'indice.
if (!empty($donnees['site_web'])) {
    repondre(201, ['ok' => true]);
}

// Nettoie un texte : enlève les espaces au début et à la fin, et remplace les retours à la ligne par des espaces
function nettoyer($texte): string
{
    return trim(preg_replace('/\s+/u', ' ', (string) $texte));
}

$prenom  = nettoyer($donnees['prenom'] ?? '');
$profil  = $donnees['profil'] ?? '';
$note    = filter_var($donnees['note'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);
$message = nettoyer($donnees['message'] ?? '');

// mb_strlen compte les caractères (et non les octets) : « é » compte pour 1
if ($prenom === '' || mb_strlen($prenom) > 30) {
    repondre(422, ['erreur' => 'Indique ton prénom (30 caractères maximum).']);
}
if (!in_array($profil, ['joueur', 'testeur', 'etudiant'], true)) {
    repondre(422, ['erreur' => 'Choisis qui tu es dans la liste.']);
}
if ($note === false) {
    repondre(422, ['erreur' => 'Choisis une note entre 1 et 5 étoiles.']);
}
if ($message === '' || mb_strlen($message) > 200) {
    repondre(422, ['erreur' => 'Écris ton avis (200 caractères maximum).']);
}

$req = db()->prepare('INSERT INTO avis (prenom, profil, note, message) VALUES (?, ?, ?, ?)');
$req->execute([$prenom, $profil, $note, $message]);

repondre(201, ['ok' => true]);
