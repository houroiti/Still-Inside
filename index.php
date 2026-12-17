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
        <div class="hero__infos">
          <p class="meta">Rythme · Horreur · 1 joueur</p>
          <a href="#trailer" class="meta meta--clair">Défiler ↓</a>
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
        <a href="#avis" class="btn btn--contour reveal">Laisser un avis</a>
      </header>
      <div class="citations">
        <figure class="citation reveal">
          <p class="citation__note" aria-label="4 étoiles sur 5">★★★★☆</p>
          <blockquote class="quote">« J’ai lâché le joystick quand la porte a claqué. »</blockquote>
          <figcaption class="meta">Lucas — testeur borne</figcaption>
        </figure>
        <figure class="citation reveal">
          <p class="citation__note" aria-label="5 étoiles sur 5">★★★★★</p>
          <blockquote class="quote">« Un savon qui couine à contretemps. Génial et stressant. »</blockquote>
          <figcaption class="meta">Inès — BUT MMI</figcaption>
        </figure>
        <figure class="citation reveal">
          <p class="citation__note" aria-label="4 étoiles sur 5">★★★★☆</p>
          <blockquote class="quote">« La poursuite à 140 BPM, c’est trop intense. »</blockquote>
          <figcaption class="meta">Nathan — joueur</figcaption>
        </figure>
      </div>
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

  <!-- MODALE TRAILER / LIGHTBOX -->
  <div class="modal" id="modal" role="dialog" aria-modal="true" aria-label="Lecteur" hidden>
    <button class="modal__close" id="modal-close" aria-label="Fermer">✕</button>
    <div class="modal__content" id="modal-content"></div>
  </div>

  <script src="js/main.js"></script>
</body>
</html>
