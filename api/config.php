<?php
require __DIR__ . '/../includes/api.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    repondre(405, ['erreur' => 'Méthode non autorisée']);
}

// FETCH_KEY_PAIR : transforme les lignes en tableau [cle => valeur]
$lignes = db()->query('SELECT cle, valeur FROM reglages')->fetchAll(PDO::FETCH_KEY_PAIR);

// Les valeurs sont stockées en texte : on remet les nombres en nombres
$reglages = [];
foreach ($lignes as $cle => $valeur) {
    $reglages[$cle] = is_numeric($valeur) ? $valeur + 0 : $valeur;
}

repondre(200, $reglages);