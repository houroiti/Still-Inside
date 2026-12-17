<?php
require __DIR__ . '/../includes/auth.php';
exiger_connexion();

// ===== 1. Traitement des actions (formulaires envoyés en POST) =====
// Après chaque action, on redirige vers cette même page (« Post/Redirect/Get ») :
// si on actualise la page, le formulaire n'est pas renvoyé une deuxième fois.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifier_csrf();

    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    switch ($action) {
        case 'difficulte':
            $niveau = filter_var($_POST['niveau'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 3]]);
            if ($niveau === false) {
                flash('Niveau de difficulté invalide.');
                break;
            }
            // Crée la ligne si elle n'existe pas, sinon la met à jour
            $req = db()->prepare(
                "INSERT INTO reglages (cle, valeur) VALUES ('difficulte', ?)
                 ON DUPLICATE KEY UPDATE valeur = VALUES(valeur)"
            );
            $req->execute([$niveau]);
            flash('Difficulté réglée sur « ' . NIVEAUX[$niveau] . ' ».');
            break;

        case 'valider':
        case 'refuser':
            if ($id === false) break;
            $statut = $action === 'valider' ? 'valide' : 'refuse';
            db()->prepare('UPDATE avis SET statut = ? WHERE id = ?')->execute([$statut, $id]);
            flash($action === 'valider' ? 'Avis validé : il est maintenant visible sur le site.' : 'Avis refusé.');
            break;

        case 'retirer':
            if ($id === false) break;
            db()->prepare("UPDATE avis SET statut = 'refuse' WHERE id = ? AND statut = 'valide'")->execute([$id]);
            flash('Avis retiré du site.');
            break;

        case 'supprimer_score':
            if ($id === false) break;
            // On supprime le score du classement, mais la partie reste comptée dans les stats
            db()->prepare('DELETE FROM scores WHERE id = ?')->execute([$id]);
            flash('Score supprimé du classement.');
            break;
    }

    header('Location: index.php');
    exit;
}

// ===== 2. Lecture des données à afficher =====

$difficulte = (int) db()->query("SELECT valeur FROM reglages WHERE cle = 'difficulte'")->fetchColumn();
if (!isset(NIVEAUX[$difficulte])) {
    $difficulte = 2;
}

$avis_en_attente = db()->query(
    "SELECT id, prenom, profil, note, message, cree_le FROM avis
     WHERE statut = 'en_attente' ORDER BY cree_le ASC, id ASC"
)->fetchAll();

$avis_publies = db()->query(
    "SELECT id, prenom, profil, note, message, cree_le FROM avis
     WHERE statut = 'valide' ORDER BY cree_le DESC, id DESC"
)->fetchAll();

$scores = db()->query(
    'SELECT s.id, s.pseudo, s.score, s.cree_le, p.duree_secondes
     FROM scores s
     LEFT JOIN parties p ON p.id = s.partie_id
     ORDER BY s.cree_le DESC, s.id DESC
     LIMIT 30'
)->fetchAll();

$message_flash = lire_flash();

// Petit formulaire avec un seul bouton (Valider, Refuser, Supprimer…)
function bouton_action(string $action, int $id, string $libelle, string $classe = '', string $confirmation = ''): string
{
    $onsubmit = $confirmation !== '' ? ' onsubmit="return confirm(\'' . e($confirmation) . '\')"' : '';
    return '<form method="post"' . $onsubmit . '>'
        . champ_csrf()
        . '<input type="hidden" name="action" value="' . e($action) . '">'
        . '<input type="hidden" name="id" value="' . $id . '">'
        . '<button type="submit" class="admin-bouton ' . e($classe) . '">' . e($libelle) . '</button>'
        . '</form>';
}

function etoiles(int $note): string
{
    return str_repeat('★', $note) . str_repeat('☆', 5 - $note);
}

function date_courte(string $date): string
{
    return date('d/m/Y à H\hi', strtotime($date));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Tableau de bord — Back-office He’s Still Inside</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Barlow+Condensed:wght@500;600&family=Cormorant+Garamond:ital,wght@1,400;1,500&family=Inter:wght@400;500&family=Special+Elite&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body class="admin">
  <header class="admin-barre">
    <p class="admin-barre__logo">HSI <span class="meta">Back-office</span></p>
    <div class="admin-barre__actions">
      <span class="meta">Connecté : <?= e($_SESSION['admin_nom']) ?></span>
      <a href="../" class="meta meta--clair" target="_blank" rel="noopener">Voir le site ↗</a>
      <form method="post" action="logout.php">
        <?= champ_csrf() ?>
        <button type="submit" class="admin-bouton">Déconnexion</button>
      </form>
    </div>
  </header>

  <main class="admin-contenu">
    <h1 class="display display--md">Tableau de bord</h1>

    <?php if ($message_flash): ?>
      <p class="admin-flash" role="status"><?= e($message_flash) ?></p>
    <?php endif; ?>

    <!-- DIFFICULTÉ -->
    <section class="admin-carte">
      <p class="meta meta--bleu">Réglage du jeu</p>
      <h2 class="display display--sm">Difficulté</h2>
      <form method="post" class="niveaux">
        <?= champ_csrf() ?>
        <input type="hidden" name="action" value="difficulte">
        <?php foreach (NIVEAUX as $valeur => $libelle): ?>
          <button type="submit" name="niveau" value="<?= $valeur ?>"
                  class="niveaux__choix<?= $valeur === $difficulte ? ' is-actif' : '' ?>"
                  aria-pressed="<?= $valeur === $difficulte ? 'true' : 'false' ?>">
            <?= e($libelle) ?>
          </button>
        <?php endforeach; ?>
      </form>
      <p class="admin-aide">Appliquée au lancement de la prochaine partie sur la borne (lue par <code>api/config.php</code>).</p>
    </section>

    <!-- AVIS -->
    <section class="admin-carte">
      <div class="admin-carte__titre">
        <h2 class="display display--sm">Avis en attente</h2>
        <span class="meta <?= $avis_en_attente ? 'meta--jaune' : '' ?>">
          <?= count($avis_en_attente) ?> à modérer
        </span>
      </div>

      <?php if (!$avis_en_attente): ?>
        <p class="admin-aide">Aucun avis à modérer.</p>
      <?php endif; ?>

      <?php foreach ($avis_en_attente as $un_avis): ?>
        <article class="admin-avis">
          <div>
            <p class="admin-avis__note" aria-label="<?= (int) $un_avis['note'] ?> étoiles sur 5"><?= etoiles($un_avis['note']) ?></p>
            <p class="quote admin-avis__message">« <?= e($un_avis['message']) ?> »</p>
            <p class="meta"><?= e($un_avis['prenom']) ?> — <?= PROFILS[$un_avis['profil']] ?> · <?= date_courte($un_avis['cree_le']) ?></p>
          </div>
          <div class="admin-avis__actions">
            <?= bouton_action('valider', $un_avis['id'], 'Valider', 'admin-bouton--vert') ?>
            <?= bouton_action('refuser', $un_avis['id'], 'Refuser', 'admin-bouton--rouge') ?>
          </div>
        </article>
      <?php endforeach; ?>

      <details class="admin-publies">
        <summary class="meta">Avis publiés sur le site (<?= count($avis_publies) ?>)</summary>
        <?php foreach ($avis_publies as $un_avis): ?>
          <article class="admin-avis">
            <div>
              <p class="admin-avis__note"><?= etoiles($un_avis['note']) ?></p>
              <p class="quote admin-avis__message">« <?= e($un_avis['message']) ?> »</p>
              <p class="meta"><?= e($un_avis['prenom']) ?> — <?= PROFILS[$un_avis['profil']] ?></p>
            </div>
            <div class="admin-avis__actions">
              <?= bouton_action('retirer', $un_avis['id'], 'Retirer', 'admin-bouton--rouge', 'Retirer cet avis du site ?') ?>
            </div>
          </article>
        <?php endforeach; ?>
        <p class="admin-aide">Seuls les 3 plus récents s’affichent sur la page d’accueil.</p>
      </details>
    </section>

    <!-- SCORES -->
    <section class="admin-carte">
      <div class="admin-carte__titre">
        <h2 class="display display--sm">Derniers scores</h2>
        <span class="meta">30 plus récents</span>
      </div>

      <?php if (!$scores): ?>
        <p class="admin-aide">Aucun score enregistré pour l’instant.</p>
      <?php endif; ?>

      <?php foreach ($scores as $ligne): ?>
        <div class="admin-score">
          <span class="admin-score__pseudo"><?= e($ligne['pseudo']) ?></span>
          <span class="meta">
            <?= date_courte($ligne['cree_le']) ?>
            <?= $ligne['duree_secondes'] !== null ? '· ' . formaterDuree($ligne['duree_secondes']) : '' ?>
          </span>
          <span class="admin-score__points"><?= formaterNombre($ligne['score']) ?></span>
          <?= bouton_action('supprimer_score', $ligne['id'], 'Supprimer', '', 'Supprimer le score de ' . $ligne['pseudo'] . ' du classement ?') ?>
        </div>
      <?php endforeach; ?>
      <p class="admin-aide">Supprimer un score le retire du classement. La partie reste comptée dans les stats.</p>
    </section>
  </main>
</body>
</html>
