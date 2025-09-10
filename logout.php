<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/Setting-Base/base.php';
require_once __DIR__.'/Setting-Base/commande.php';

$connexion = new Connexion();

$utilisateur = UsersFactory::logoutUser($connexion);
$utilisateur->logout();