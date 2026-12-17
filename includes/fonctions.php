<?php
// Fonctions d'affichage utilisées par le site et par le back-office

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

// Raccourci pour afficher un texte en toute sécurité (protection XSS)
function e($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

// Libellé affiché selon le profil choisi dans le formulaire d'avis
const PROFILS = ['joueur' => 'joueur', 'testeur' => 'testeur borne', 'etudiant' => 'étudiant MMI'];

// Niveaux de difficulté envoyés au jeu par api/config.php
const NIVEAUX = [1 => 'Facile', 2 => 'Normal', 3 => 'Difficile'];
