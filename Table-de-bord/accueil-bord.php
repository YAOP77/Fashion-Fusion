<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/header-bord.php';
require_once __DIR__.'/Base-table-de-bord/base-bord.php';
require_once __DIR__.'/Base-table-de-bord/commande-bord.php';

// if(!isset($_SESSION['nom_utilisateur'])){
//     header("location: login-bord.php");
//     exit();
// }

$connexion = new Administrateur();
$readAll = AdminFactory::AdministrateurReadAll($connexion);

$readedALlProduits = $readAll->readAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

        body {
            font-family:'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
        }

        main {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        h1 {
            width: 530px;
            font-size: 3em;
            text-align: center;
            position: relative;
            left: 40%;
            top: 100px;
            /* border: 2px solid #000; */
        }

        h2 {
            font-size: 2em;
        }

        .container {
            width: 70%;
            margin: auto;
            position: relative;
            top: 130px;
            left: 9%;
            display: flex;
            flex-direction: row;
            gap: 210px;
            justify-items: center;
            cursor: pointer;
            border-radius: 30px;
            border: 1px solid #000;
            transition: 1s ease;
            border: 1px solid rgb(206, 206, 206);
        }

        .container:hover {
            transform: scale(1.1);
            box-shadow: 7px 7px 10px rgb(182, 181, 181);
        } 

        .container-picture img {
            position: relative;
            left: 25%;
            object-fit: contain;
            width: 295px;
            height: 300px;
        }

        .container .container-parametre {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .container .container-parametre .container-button {
            position: relative;
            top: 40px;
            display: flex;
            flex-direction: row;
            gap: 10px;
        }

        .container .container-parametre .container-button button {
            padding: 10px;
            color: #fff;
            background-color: #000;
            transition: 0.5s;
            cursor: pointer;
            border-radius: 10px;
            border: 1px solid #000;
        }

        .container .container-parametre .container-button button:hover {
            background-color: #3d3d3d;
        }

        .note {
            font-size: 1.3em;
            color:rgb(0, 0, 0);
        }
        
        .prix {
            font-weight: bold;
            font-size: 1.7em;
            color: #3d3d3d;
        }

    </style>
    <title>accueil</title>
</head>
<body>
    <main>
        <h1>Tout les produits</h1>
        <?php if(is_iterable($readedALlProduits)): ?>
            <?php foreach($readedALlProduits as $readedProduits): ?>
                <a href="view-bord.php?id=<?= $readedProduits['id'] ?>" class="container-link">
                    <div class="container">
                    <div class="container-picture">
                        <img src="../Image/<?= $readedProduits['image'] ?>" alt="">
                    </div>
                </a>
                <a href="view-bord.php?id=<?= $readedProduits['id'] ?>" class="container-link">
                    <div class="container-parametre">
                        <h2><?= $readedProduits['nom_produit'] ?></h2><hr>
                        <p class="prix"><?= $readedProduits['prix'] ?></p>
                        <i><?= substr($readedProduits['description_produit'], 0,120) ?>.</i>
                        <!-- <p class="note">Note : <i>5</i></p> -->
                        <div class="container-button">
                            <button type="submit">Modification</button>
                            <button type="submit">Supprimer</button>
                        </div>
                    </div>
                </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>

<style>

    @media screen and (max-width: 1299px) {

        /* main {
            display: flex;
            flex-direction: column;
        } */

        h1 {
            position: relative;
            left: 27%;
        }

        .container {
            position: absolute;
            top: 250px;
            right: 180px;
        }
    }

    @media screen and (max-width: 1150px) {
        h1 {
            position: relative;
            left: 25%;
        }

        .container {
            position: absolute;
            top: 250px;
            right: 80px;
        }
    }

    @media screen and (max-width: 1100px) {

        h1 {
            position: relative;
            left: 14%;
        }

        .container-parametre {
            position: absolute;
            left: 60%;
        }
    }

    @media screen and (max-width: 900px) {

        h1 {
            position: relative;
            left: 22%;
        }

        .container-picture img {
            width: 60%;
            position: relative;
            right: 20px;
            /* border: 1px solid #000; */
        }
    }

    @media screen and (max-width: 850px) {
        h1 {
            font-size: 2.8m;
            position: relative;
            left: 13%;
        }
    }

    @media screen and (max-width: 643px) {
        h1 {
            font-size: 2.8m;
            position: relative;
            left: 0;
        }
    }

    @media screen and (max-width: 520px) {
        h1 {
            font-size: 2.8m;
            position: relative;
            left: -1%;
        }
    }

    @media screen and (max-width: 864px) {

        h1 {
            font-size: 2.8m;
            position: relative;
            right: 20px;
        }

        .container {
            height: 600px;
            width: 480px;
            display: flex;
            flex-direction: column;
        }

        .container-picture {
            width: 430px;
            position: relative;
            left: 6px;
        }

        .container-parametre {
            align-items: center;
            position: absolute;
            top: 270px;
            left: 122px;
            /* border: 1px solid #000; */
        }
    }
</style>