<?php
// includes/config.example.php
// MODÈLE du fichier de configuration.
// Chaque membre le copie en "config.php" (dans ce même dossier) et le complète
// avec ses propres identifiants. config.php n'est PAS envoyé sur GitHub.

const NOM_SITE = 'Popcorn Review';

// Adresse de la racine du site, depuis http://localhost
const BASE_URL = '/popcorn-review/';

// Connexion à la base de données
const DB_HOTE = 'localhost';
const DB_PORT = 3306;          // si WAMP utilise MariaDB par défaut, MySQL est souvent sur 3308
const DB_NOM = 'popcorn_review';
const DB_UTILISATEUR = 'root';
const DB_MOT_DE_PASSE = '';
