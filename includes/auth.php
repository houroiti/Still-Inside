<?php
// Session et sécurité du back-office : à inclure en premier dans chaque page de admin/
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fonctions.php';

// Cookie de session : illisible en JavaScript (httponly), jamais envoyé depuis un autre site (samesite),
// et uniquement en HTTPS quand le site l'utilise (secure)
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Strict',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_name('hsi_admin');
session_start();

function admin_connecte(): bool
{
    return isset($_SESSION['admin_id']);
}

// Renvoie vers la page de connexion si personne n'est connecté
function exiger_connexion(): void
{
    if (!admin_connecte()) {
        header('Location: login.php');
        exit;
    }
}

// --- Protection CSRF ---
// Chaque formulaire contient un jeton secret stocké dans la session.
// Un autre site ne connaît pas ce jeton : il ne peut donc pas envoyer un formulaire à ta place.

function jeton_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function champ_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . jeton_csrf() . '">';
}

function verifier_csrf(): void
{
    if (!hash_equals(jeton_csrf(), $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Jeton de sécurité invalide. Recharge la page et réessaie.');
    }
}

// --- Message « flash » : affiché une seule fois après une action (ex. « Avis validé ») ---

function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function lire_flash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
