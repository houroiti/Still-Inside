<?php
require __DIR__ . '/includes/db.php';

// 185 → "3 min 05" ; 21360 → "5 h 56"
function formaterDuree(int $secondes): string
{
    if ($secondes >= 3600) {
        return floor($secondes / 3600) . ' h ' . str_pad(floor(($secondes % 3600) / 60), 2, '0', STR_PAD_LEFT);
    }
    return floor($secondes / 60) . ' min ' . str_pad($secondes % 60, 2, '0', STR_PAD_LEFT);
}

// 2300 → "2 300"
function formaterNombre(int $nombre): string
{
    return number_format($nombre, 0, ',', ' ');
}

// Valeurs par défaut si la base ne répond pas
$stats = ['nb_parties' => 0, 'duree_moyenne' => 0, 'meilleur_score' => 0, 'duree_totale' => 0];
$top10 = [];
$avis = [];

// Libellé affiché sous chaque avis selon le profil choisi dans le formulaire
$profils = ['joueur' => 'joueur', 'testeur' => 'testeur borne', 'etudiant' => 'étudiant MMI'];

try {
    $stats = db()->query(
        'SELECT COUNT(*)                       AS nb_parties,
                COALESCE(AVG(duree_secondes), 0) AS duree_moyenne,
                COALESCE(MAX(score), 0)          AS meilleur_score,
                COALESCE(SUM(duree_secondes), 0) AS duree_totale
         FROM parties'
    )->fetch();
    // AVG renvoie un décimal ("182.3333") : on arrondit tout en entiers
    $stats = array_map(fn($valeur) => (int) round((float) $valeur), $stats);

    $top10 = db()->query(
        'SELECT s.pseudo, s.score, p.duree_secondes
         FROM scores s
         LEFT JOIN parties p ON p.id = s.partie_id
         ORDER BY s.score DESC, s.cree_le ASC
         LIMIT 10'
    )->fetchAll();

    // Les 3 derniers avis validés dans le back-office
    $avis = db()->query(
        "SELECT prenom, profil, note, message FROM avis
         WHERE statut = 'valide'
         ORDER BY cree_le DESC, id DESC
         LIMIT 3"
    )->fetchAll();
} catch (PDOException $e) {
    // Base inaccessible : la page s'affiche quand même, sans les chiffres
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>He’s Still Inside — Jeu d’arcade rythme &amp; horreur</title>
  <meta name="description" content="Un petit savon. Une maison pleine de scènes de crime. Et quelqu’un qui écoute chaque couinement. Bientôt sur borne d’arcade.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Barlow+Condensed:wght@500;600&family=Cormorant+Garamond:ital,wght@1,400;1,500&family=Inter:wght@400;500&family=Special+Elite&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <div class="grain" aria-hidden="true"></div>

  <!-- NAV -->
  <header class="nav" id="nav">
    <a href="#top" class="nav__logo" aria-label="Retour en haut">HSI</a>
    <nav class="nav__links" id="menu" aria-label="Navigation principale">
      <a href="#trailer">Trailer</a>
      <a href="#maison">La maison</a>
      <a href="#personnages">Personnages</a>
      <a href="#captures">Captures</a>
      <a href="#classement">Classement</a>
    </nav>
    <a href="#classement" class="btn btn--contour nav__cta">Voir le classement</a>
    <button class="nav__burger" id="burger" aria-label="Ouvrir le menu" aria-expanded="false" aria-controls="menu">
      <span></span><span></span>
    </button>
  </header>

  <main id="top">
    <!-- HERO -->
    <section class="hero">
      <div class="hero__bg" data-parallax></div>
      <div class="hero__light" aria-hidden="true"></div>
      <div class="hero__content">
        <div class="hero__text">
          <p class="meta meta--jaune reveal">Bientôt sur borne d’arcade</p>
          <h1 class="hero__title reveal">He’s still<br>inside</h1>
          <p class="quote hero__quote reveal">Il est toujours dans la maison.</p>
          <div class="hero__cta reveal">
            <button class="btn btn--bois" data-trailer><span aria-hidden="true">▶</span> Regarder le trailer</button>
            <a href="#maison" class="btn btn--contour">Découvrir le jeu</a>
          </div>
        </div>

      </div>
    </section>

    <!-- TRAILER -->
    <section class="trailer" id="trailer">
      <p class="meta meta--bleu reveal">Trailer officiel n°1</p>
      <h2 class="display display--center reveal">Ne fais pas de bruit</h2>
      <button class="trailer__player reveal" data-trailer aria-label="Lire le trailer">
        <span class="trailer__play" aria-hidden="true">▶</span>
        <span class="meta meta--clair">Regarder · 1:42</span>
      </button>
    </section>

    <!-- LA MAISON -->
    <section class="maison" id="maison">
      <div class="maison__intro">
        <p class="meta meta--bleu reveal">La maison</p>
        <p class="quote maison__quote reveal">Une maison. Trois pièces.<br>Et quelqu’un qui écoute chaque couinement.</p>
      </div>

      <article class="piece piece--bain">
        <div class="drip" aria-hidden="true"></div>
        <div class="piece__text">
          <p class="piece__num reveal"><span class="piece__bar"></span>01 / 03</p>
          <h3 class="display display--xl reveal">La salle<br>de bain</h3>
          <p class="meta piece__meta reveal">Phase 1 · Musique lente · 70 BPM</p>
          <p class="body reveal">Le calme avant la tempête. L’eau goutte, la lumière grésille. Apprends à frotter les taches sur le temps, avant que quelqu’un ne t’entende.</p>
        </div>
      </article>

      <article class="piece piece--cuisine">
        <div class="drip" aria-hidden="true"></div>
        <div class="piece__text">
          <p class="piece__num reveal"><span class="piece__bar"></span>02 / 03</p>
          <h3 class="display display--xl reveal">La cuisine</h3>
          <p class="meta piece__meta reveal">Phase 2 · Le tempo monte · 105 BPM</p>
          <p class="body reveal">Plus de taches, plus de bruit. Au fond, une porte tremble. À 50 %, elle s’entrouvre sur une lueur rouge. Il te regarde.</p>
        </div>
      </article>

      <article class="piece piece--poursuite">
        <div class="drip" aria-hidden="true"></div>
        <div class="piece__text">
          <p class="piece__num reveal"><span class="piece__bar"></span>03 / 03</p>
          <h3 class="display display--xl reveal">La<br>poursuite</h3>
          <p class="meta piece__meta reveal">Phase 3 · Course · 140 BPM</p>
          <p class="body reveal">La grande flaque est nettoyée, la porte claque. Cours, saute, glisse sur les temps forts. Trois erreurs et il t’attrape.</p>
        </div>
      </article>
    </section>

    <!-- PERSONNAGES -->
    <section class="personnages" id="personnages">
      <header class="section-head section-head--stack">
        <div>
          <p class="meta meta--bleu reveal">Personnages</p>
          <h2 class="display reveal">Le savon et l’ombre</h2>
        </div>
        <p class="body body--muted reveal">Deux personnages, un seul couloir. Plus l’un nettoie, plus l’autre se rapproche.</p>
      </header>
      <div class="portraits">
        <div class="drip" aria-hidden="true"></div>
        <article class="portrait portrait--savon">
          <p class="meta meta--rose reveal">Le héros malgré lui</p>
          <h3 class="display display--xl reveal">Le savon</h3>
          <p class="quote portrait__quote reveal">« Je suis juste là pour nettoyer. »</p>
          <p class="body reveal">Rose et propre au début, il s’use à chaque glissade et finit gris, puis moisi. Il recharge ses pouvoirs avec l’eau : mousse, bulle de silence, traînée savonneuse.</p>
        </article>
        <article class="portrait portrait--tueur">
          <p class="meta meta--bleu reveal">L’antagoniste</p>
          <h3 class="display display--xl reveal">Le tueur</h3>
          <p class="quote portrait__quote reveal">« Chaque bruit me rapproche de toi. »</p>
          <p class="body reveal">On ne voit que ses yeux. Il rôde dans la maison, guette chaque couinement et attend que la porte claque pour te poursuivre.</p>
        </article>
      </div>
    </section>

    <!-- CAPTURES -->
    <section class="captures container" id="captures">
      <header class="section-head">
        <div>
          <p class="meta meta--bleu reveal">Galerie</p>
          <h2 class="display reveal">Captures</h2>
        </div>
        <a href="#captures" class="meta meta--clair reveal">Voir toutes les captures →</a>
      </header>
      <div class="gallery">
        <button class="shot shot--big img-poursuite reveal" data-lightbox="img/poursuite.jpg" aria-label="Agrandir la capture de la poursuite"></button>
        <button class="shot img-bain reveal" data-lightbox="img/salle-de-bain.jpg" aria-label="Agrandir la capture de la salle de bain"></button>
        <button class="shot img-cuisine reveal" data-lightbox="img/cuisine.jpg" aria-label="Agrandir la capture de la cuisine"></button>
        <button class="shot img-hero reveal" data-lightbox="img/hero.jpg" aria-label="Agrandir la capture de la maison"></button>
        <button class="shot img-tueur reveal" data-lightbox="img/tueur.jpg" aria-label="Agrandir la capture du tueur"></button>
        <button class="shot img-savon reveal" data-lightbox="img/savon.jpg" aria-label="Agrandir la capture du savon"></button>
      </div>
    </section>

    <!-- CLASSEMENT -->
    <section class="classement" id="classement">
      <div class="container">
        <header class="section-head">
          <div>
            <p class="meta meta--bleu reveal">Classement de la borne</p>
            <h2 class="display reveal">Top 10</h2>
          </div>
          <p class="meta reveal">Mis à jour après chaque partie</p>
        </header>

        <div class="stats">
          <div class="stat reveal">
            <span class="stat__valeur"><?= formaterNombre($stats['nb_parties']) ?></span>
            <span class="meta">Parties jouées</span>
          </div>
          <div class="stat reveal">
            <span class="stat__valeur"><?= formaterDuree($stats['duree_moyenne']) ?></span>
            <span class="meta">Durée moyenne</span>
          </div>
          <div class="stat reveal">
            <span class="stat__valeur stat__valeur--jaune"><?= formaterNombre($stats['meilleur_score']) ?></span>
            <span class="meta">Meilleur score</span>
          </div>
          <div class="stat reveal">
            <span class="stat__valeur"><?= formaterDuree($stats['duree_totale']) ?></span>
            <span class="meta">Passées dans la maison</span>
          </div>
        </div>

        <?php if (empty($top10)): ?>
          <p class="quote classement__vide reveal">Personne n’a encore survécu. Sois le premier.</p>
        <?php else: ?>
          <div class="tableau__entete meta" aria-hidden="true">
            <span>#</span><span>Pseudo</span><span>Survie</span><span>Score</span>
          </div>
          <ol class="tableau">
            <?php foreach ($top10 as $i => $ligne): ?>
              <li class="tableau__ligne reveal<?= $i === 0 ? ' tableau__ligne--premier' : '' ?><?= $i >= 3 ? ' tableau__ligne--attenue' : '' ?>">
                <span class="tableau__rang"><?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?></span>
                <span class="tableau__pseudo"><?= htmlspecialchars($ligne['pseudo']) ?></span>
                <span class="meta tableau__survie">
                  <?= $ligne['duree_secondes'] !== null ? formaterDuree($ligne['duree_secondes']) : '—' ?>
                </span>
                <span class="tableau__score"><?= formaterNombre($ligne['score']) ?></span>
              </li>
            <?php endforeach; ?>
          </ol>
        <?php endif; ?>
      </div>
    </section>

    <!-- AVIS -->
    <section class="avis container" id="avis">
      <header class="section-head">
        <div>
          <p class="meta meta--bleu reveal">Ils ont testé</p>
          <h2 class="display reveal">Ils y ont survécu</h2>
        </div>
        <button class="btn btn--contour reveal" data-avis>Laisser un avis</button>
      </header>
      <?php if (empty($avis)): ?>
        <p class="quote classement__vide reveal">Aucun avis pour l’instant. Sois le premier à raconter.</p>
      <?php else: ?>
        <div class="citations">
          <?php foreach ($avis as $un_avis): ?>
            <figure class="citation reveal">
              <p class="citation__note" aria-label="<?= (int) $un_avis['note'] ?> étoiles sur 5">
                <?= str_repeat('★', $un_avis['note']) . str_repeat('☆', 5 - $un_avis['note']) ?>
              </p>
              <blockquote class="quote">« <?= htmlspecialchars($un_avis['message']) ?> »</blockquote>
              <figcaption class="meta">
                <?= htmlspecialchars($un_avis['prenom']) ?> — <?= $profils[$un_avis['profil']] ?>
              </figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

    <!-- APPEL FINAL -->
    <section class="final">
      <div class="drip" aria-hidden="true"></div>
      <p class="meta meta--jaune reveal">Sur borne d’arcade</p>
      <h2 class="display display--xl display--center reveal">Viens jouer.<br>Si tu oses.</h2>
      <div class="hero__cta reveal">
        <button class="btn btn--bois" data-trailer><span aria-hidden="true">▶</span> Regarder le trailer</button>
        <a href="#" class="btn btn--contour">Suivre sur Instagram</a>
      </div>
    </section>
  </main>

  <!-- FOOTER -->
  <footer class="footer container">
    <div class="footer__cols">
      <div><p class="meta meta--bleu">Le jeu</p><a href="#trailer">Trailer</a><a href="#maison">La maison</a><a href="#personnages">Personnages</a><a href="#captures">Captures</a></div>
      <div><p class="meta meta--bleu">Le projet</p><a href="#">Page Kickstarter</a><a href="#">Presskit</a></div>
      <div><p class="meta meta--bleu">L’équipe</p><span>Shéra</span><span>Houroiti</span><span>Thaïs</span><span>Myriam</span><span>Simon</span></div>
      <div><p class="meta meta--bleu">Suivre</p><a href="#">Instagram</a><a href="#">YouTube</a><a href="#">Contact</a></div>
    </div>
    <p class="footer__wordmark" aria-hidden="true">He’s still inside</p>
    <div class="footer__legal">
      <p class="meta">SAE WS501 · Projet de fin d’études · 2026–2027</p>
      <p class="meta">Mentions légales · Cookies</p>
    </div>
  </footer>

  <!-- FORMULAIRE D'AVIS (copié dans la modale par js/main.js) -->
  <template id="tpl-avis">
    <form class="form-avis" novalidate>
      <p class="meta meta--bleu">Tu en es sorti vivant ?</p>
      <h2 class="display display--md">Laisser un avis</h2>

      <div class="form-avis__ligne">
        <label class="form-avis__champ">
          <span class="meta">Prénom</span>
          <input type="text" name="prenom" maxlength="30" autocomplete="given-name" required>
        </label>
        <label class="form-avis__champ">
          <span class="meta">Tu es…</span>
          <select name="profil" required>
            <option value="joueur">Joueur</option>
            <option value="testeur">Testeur borne</option>
            <option value="etudiant">Étudiant MMI</option>
          </select>
        </label>
      </div>

      <fieldset class="form-avis__champ form-avis__note">
        <legend class="meta">Ta note</legend>
        <div class="etoiles">
          <?php for ($n = 1; $n <= 5; $n++): ?>
            <label>
              <input type="radio" name="note" value="<?= $n ?>" required>
              <span aria-hidden="true">★</span>
              <span class="sr-only"><?= $n ?> étoile<?= $n > 1 ? 's' : '' ?></span>
            </label>
          <?php endfor; ?>
        </div>
      </fieldset>

      <label class="form-avis__champ">
        <span class="meta">Ton avis</span>
        <textarea name="message" maxlength="200" rows="3" required></textarea>
        <span class="meta form-avis__compteur" aria-live="polite">0 / 200</span>
      </label>

      <!-- Pot de miel : caché aux visiteurs, seuls les robots le remplissent -->
      <input type="text" name="site_web" class="form-avis__miel" tabindex="-1" autocomplete="off" aria-hidden="true">

      <p class="form-avis__erreur" role="alert"></p>

      <div class="form-avis__bas">
        <p class="form-avis__info">Ton avis sera publié après validation par l’équipe.</p>
        <button type="submit" class="btn btn--bois">Envoyer mon avis</button>
      </div>
    </form>
  </template>

  <!-- MODALE TRAILER / LIGHTBOX / AVIS -->
  <div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Lecteur" hidden>
    <button class="modal__close" id="modal-close" aria-label="Fermer">✕</button>
    <div class="modal__content" id="modal-content"></div>
  </div>

  <script src="js/main.js"></script>
</body>
</html>
