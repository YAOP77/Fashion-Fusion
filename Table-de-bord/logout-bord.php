<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/Base-table-de-bord/base-bord.php';
require_once __DIR__.'/Base-table-de-bord/commande-bord.php';

$connexion = new Connexion();
if(isset($_SESSION['nom_utilisateur'])){
    session_unset();
    session_destroy();

    $administrateur = LoginAdminFactory::loginAdmin($connexion);
    $administrateur->logout();
    header("location: login-bord.php");
}
?>