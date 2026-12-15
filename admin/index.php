<?php
// admin/index.php : l'entrée de l'administration renvoie vers la gestion des utilisateurs
require_once __DIR__ . '/../includes/init.php';

exigerRole([3]);
rediriger('admin/utilisateurs.php');
