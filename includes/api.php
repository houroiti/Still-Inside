<?php
require __DIR__ . '/db.php';

// Réponse en JSON + autorisation CORS (le jeu tourne sur un autre domaine)
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Api-Key');
header('Cache-Control: no-store'); // toujours renvoyer les données à jour

// Envoie une réponse JSON avec un code HTTP et arrête le script
function repondre(int $code, array $donnees): void
{
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

// En cas d'erreur imprévue, on renvoie un JSON propre sans afficher les détails
set_exception_handler(function () {
    repondre(500, ['erreur' => 'Erreur serveur']);
});

// Le navigateur envoie d'abord une requête OPTIONS pour vérifier le CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}