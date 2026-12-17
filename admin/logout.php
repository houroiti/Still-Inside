<?php
require __DIR__ . '/../includes/auth.php';

// La déconnexion se fait par un formulaire POST avec jeton CSRF :
// un simple lien piégé sur un autre site ne peut pas te déconnecter
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
verifier_csrf();

// Vide la session, supprime le cookie, puis détruit la session côté serveur
$_SESSION = [];
$parametres = session_get_cookie_params();
setcookie(session_name(), '', [
    'expires'  => time() - 3600,
    'path'     => $parametres['path'],
    'secure'   => $parametres['secure'],
    'httponly' => $parametres['httponly'],
    'samesite' => $parametres['samesite'],
]);
session_destroy();

header('Location: login.php');
exit;
