CREATE DATABASE IF NOT EXISTS still_inside
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE still_inside;

-- Chaque partie jouée sur la borne (sert aux stats)
CREATE TABLE parties (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  score INT UNSIGNED NOT NULL DEFAULT 0,
  duree_secondes INT UNSIGNED NOT NULL,
  nb_joueurs TINYINT UNSIGNED NOT NULL DEFAULT 1,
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
  ('difficulte', '2'),
  ('bpm', '120'),
  ('vies', '3');

-- Les comptes du back-office
CREATE TABLE admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  identifiant VARCHAR(50) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL
);