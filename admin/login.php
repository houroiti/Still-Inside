<?php
require __DIR__ . '/../includes/auth.php';

// Déjà connecté : direction le tableau de bord
if (admin_connecte()) {
    header('Location: index.php');
    exit;
}

$erreur = null;
$identifiant = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    $identifiant = trim($_POST['identifiant'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    $req = db()->prepare('SELECT id, mot_de_passe FROM admins WHERE identifiant = ?');
    $req->execute([$identifiant]);
    $admin = $req->fetch();

    // password_verify compare le mot de passe tapé avec le hash stocké
    if ($admin && password_verify($mot_de_passe, $admin['mot_de_passe'])) {
        // Nouvel identifiant de session à la connexion : empêche le vol de session (« session fixation »)
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_nom'] = $identifiant;
        header('Location: index.php');
        exit;
    }

    // Même message que l'identifiant soit faux ou le mot de passe : on ne dit pas lequel
    sleep(1); // ralentit les tentatives en série
    $erreur = 'Identifiant ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Connexion — Back-office He’s Still Inside</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Barlow+Condensed:wght@500;600&family=Cormorant+Garamond:ital,wght@1,400;1,500&family=Inter:wght@400;500&family=Special+Elite&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin admin--login">
  <main>
    <form class="admin-carte login" method="post">
      <p class="login__logo">HSI</p>
      <p class="meta meta--bleu">Back-office</p>
      <h1 class="display display--md">Connexion</h1>

      <?= champ_csrf() ?>

      <label class="admin-champ">
        <span class="meta">Identifiant</span>
        <input type="text" name="identifiant" value="<?= e($identifiant) ?>" autocomplete="username" required autofocus>
      </label>
      <label class="admin-champ">
        <span class="meta">Mot de passe</span>
        <input type="password" name="mot_de_passe" autocomplete="current-password" required>
      </label>

      <?php if ($erreur): ?>
        <p class="admin-erreur" role="alert"><?= e($erreur) ?></p>
      <?php endif; ?>

      <button type="submit" class="btn btn--bois">Se connecter</button>
      <a href="../" class="meta login__retour">← Retour au site</a>
    </form>
  </main>
</body>
</html>
