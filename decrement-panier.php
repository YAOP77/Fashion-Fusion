<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/Setting-Base/base.php';
require_once __DIR__.'/Setting-Base/commande.php';

if(isset($_GET['decrement'])){
    $idDecrement = $_GET['decrement'];
    
    if(isset($_GET['panier'][$idDecrement]) || $_GET['panier'][$idDecrement] < 1) {
        $increment = $_GET['panier'][$idDecrement]--;
    } else {
        unset($_GET['panier'][$idDecrement]);
    }

    header("location: panier-achat.php");
}

?>