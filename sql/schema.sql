CREATE DATABASE IF NOT EXISTS still_inside
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE still_inside;

-- Chaque partie jouée sur la borne (sert aux stats)
CREATE TABLE parties (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  score INT UNSIGNED NOT NULL DEFAULT 0,
  duree_secondes INT UNSIGNED NOT NULL,
  jouee_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Les scores enregistrés avec un pseudo de 3 caractères
CREATE TABLE scores (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  partie_id INT UNSIGNED NULL,
  pseudo CHAR(3) NOT NULL,
  score INT UNSIGNED NOT NULL,
  cree_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_score (score),
  FOREIGN KEY (partie_id) REFERENCES parties(id) ON DELETE SET NULL
);

-- Les réglages que le jeu lit au lancement (modifiables dans le back-office)
CREATE TABLE reglages (
  cle VARCHAR(50) PRIMARY KEY,
  valeur VARCHAR(255) NOT NULL,
  modifie_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO reglages (cle, valeur) VALUES
  ('difficulte', '2');

-- Les comptes du back-office
CREATE TABLE admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  identifiant VARCHAR(50) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL
);

-- Les avis laissés sur le site (publiés seulement une fois validés dans le back-office)
CREATE TABLE avis (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  prenom VARCHAR(30) NOT NULL,
  profil ENUM('joueur', 'testeur', 'etudiant') NOT NULL,
  note TINYINT UNSIGNED NOT NULL,
  message VARCHAR(200) NOT NULL,
  statut ENUM('en_attente', 'valide', 'refuse') NOT NULL DEFAULT 'en_attente',
  cree_le DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_statut (statut, cree_le)
);

-- Avis de départ (à remplacer par les vrais retours après les tests sur la borne)
INSERT INTO avis (prenom, profil, note, message, statut) VALUES
  ('Nathan', 'joueur',   4, 'La poursuite à 140 BPM, c’est trop intense.', 'valide'),
  ('Inès',   'etudiant', 5, 'Un savon qui couine à contretemps. Génial et stressant.', 'valide'),
  ('Lucas',  'testeur',  4, 'J’ai lâché le joystick quand la porte a claqué.', 'valide');