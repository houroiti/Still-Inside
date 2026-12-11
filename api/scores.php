<?php
require __DIR__ . '/../includes/api.php';

$methode = $_SERVER['REQUEST_METHOD'];

// --- GET : le classement ---
if ($methode === 'GET') {
    $limite = min(max((int) ($_GET['limite'] ?? 10), 1), 100);

    $req = db()->prepare(
        'SELECT pseudo, score, cree_le FROM scores
         ORDER BY score DESC, cree_le ASC
         LIMIT :limite'
    );
    $req->bindValue(':limite', $limite, PDO::PARAM_INT);
    $req->execute();

    repondre(200, ['scores' => $req->fetchAll()]);
}

if ($methode !== 'POST') {
    repondre(405, ['erreur' => 'Méthode non autorisée']);
}

// --- POST : enregistrer une partie ---

// 1. Vérifier la clé API
$cle = $_SERVER['HTTP_X_API_KEY'] ?? '';
if (!hash_equals(config('api_key'), $cle)) {
    repondre(401, ['erreur' => 'Clé API invalide']);
}

// 2. Lire le JSON envoyé par le jeu
$donnees = json_decode(file_get_contents('php://input'), true);
if (!is_array($donnees)) {
    repondre(400, ['erreur' => 'JSON invalide']);
}

// 3. Valider les données
$score = filter_var($donnees['score'] ?? null, FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 0]]);
$duree = filter_var($donnees['duree_secondes'] ?? null, FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 0, 'max_range' => 3600]]);
$nbJoueurs = filter_var($donnees['nb_joueurs'] ?? 1, FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 2]]);

if ($score === false || $duree === false || $nbJoueurs === false) {
    repondre(422, ['erreur' => 'score, duree_secondes ou nb_joueurs invalide']);
}

$pseudo = null;
if (!empty($donnees['pseudo'])) {
    $pseudo = strtoupper(trim($donnees['pseudo']));
    if (!preg_match('/^[A-Z0-9]{3}$/', $pseudo)) {
        repondre(422, ['erreur' => 'Le pseudo doit faire 3 lettres ou chiffres']);
    }
}

// 4. Enregistrer (transaction : soit tout passe, soit rien)
$pdo = db();
$pdo->beginTransaction();

$req = $pdo->prepare('INSERT INTO parties (score, duree_secondes, nb_joueurs) VALUES (?, ?, ?)');
$req->execute([$score, $duree, $nbJoueurs]);
$partieId = (int) $pdo->lastInsertId();

if ($pseudo !== null) {
    $req = $pdo->prepare('INSERT INTO scores (partie_id, pseudo, score) VALUES (?, ?, ?)');
    $req->execute([$partieId, $pseudo, $score]);
}

$pdo->commit();

repondre(201, ['ok' => true, 'partie_id' => $partieId]);