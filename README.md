# He's Still Inside — site du jeu

Site promotionnel du jeu d'arcade **He's Still Inside**, il présente le jeu, reçoit les scores envoyés par la borne et permet de régler le jeu à distance.

## Stack

- **Front** : HTML / CSS / JavaScript, sans framework
- **Back** : PHP 8 (PDO) + MySQL

## Structure

```
index.php       la page du site
css/style.css   les styles (couleurs = variables Figma)
js/main.js      nav, menu mobile, apparitions au scroll, parallaxe, modale trailer et captures
img/            les images
api/            l'API appelée par le jeu (réponses en JSON)
admin/          le back-office
includes/       connexion à la base et configuration (non accessible depuis le navigateur)
sql/            le schéma de la base de données
scripts/        scripts à lancer dans le terminal (non accessible depuis le navigateur)
```

## Installation en local

1. Placer le projet dans le dossier `htdocs` de MAMP
2. Importer `sql/schema.sql` dans MySQL (phpMyAdmin > onglet SQL)
3. Copier `includes/config.exemple.php` en `includes/config.php` et renseigner les identifiants
4. Ouvrir http://localhost:8888/Still-Inside/

## Back-office

Accessible sur `admin/` : réglage de la difficulté du jeu, modération des avis, suppression de scores.

Pas de page d'inscription : un compte se crée (ou change de mot de passe) dans le terminal, depuis la racine du projet :

```bash
php scripts/creer_admin.php identifiant
```

## API utilisée par le jeu

| Méthode | Route | Rôle |
|---|---|---|
| `POST` | `api/scores.php` | Enregistre une partie (score, durée, pseudo). En-tête `X-Api-Key` obligatoire |
| `GET` | `api/scores.php` | Renvoie le classement |
| `GET` | `api/config.php` | Renvoie les réglages du jeu : `difficulte` (1 = facile, 2 = normal, 3 = difficile) |
| `POST` | `api/avis.php` | Enregistre un avis du formulaire du site (publié après validation dans le back-office) |

## Trailer

Dans `js/main.js`, mettre l'ID de la vidéo YouTube dans `TRAILER_YOUTUBE_ID`. Sans ID, la modale affiche « Bientôt… ».

## Polices (Google Fonts)

Special Elite (titre du jeu), Anton (titres), Cormorant Garamond italique (citations), Barlow Condensed (labels), Inter (texte).