<?php
// includes/init.php : inclus EN PREMIER par toutes les pages
//   À la racine du site :  require_once __DIR__ . '/includes/init.php';
//   Dans admin/, critique/ ou maquettes/ :  require_once __DIR__ . '/../includes/init.php';

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/fonctions.php';
require_once __DIR__ . '/auth.php';

session_start();
