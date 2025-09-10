<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/header-bord.php';
require_once __DIR__.'/Base-table-de-bord/base-bord.php';
require_once __DIR__.'/Base-table-de-bord/commande-bord.php';

if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $id = $_GET['id'];
}

$connexion = new Administrateur();

$readedId = AdminFactory::AdministrateurReadById($connexion);
$readedById = $readedId->readByID($id);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family:'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif ;
        }

        main {
            padding-top: 40px;
        }

        i {
            font-size: 1.3em;
        }

        .container-main {
            position: relative;
            left: 70px;
            width: 700px;
            margin: auto;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 20px;
            /* border: 1px solid #000; */
        }

        .container-main .detail-picture {
            position: relative;
            bottom: 15px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 40px;
            /* border: 1px solid #000; */
        }
        
        .container-main .detail-picture .price {
            font-size: 2.4em;
            color: #777;
        }

        .picture-container img {
            width: 10px;
            border: 1px solid #000;
        }

        .detail-picture .div1 {
            display: flex;
            flex-direction: column;
            gap: 15px;
            /* align-items: center; */
        }

        .about-picture {
            display: flex;
            flex-direction: column;
            gap: 20px;
            width: 550px;
            /* border: 1px solid #000; */
        }

        .about-picture .btn-panier {
            width: 150px;
            padding: 10px;
            cursor: pointer;
            background-color: #000;
            /* align-items: center; */
            border-radius: 5px;
            transition: 0.5s;
            position: relative;
            left: 30%;
            border: 1px solid #000;
        }

        .about-picture .btn-panier:hover {
            background-color: #3d3d3d;
        }
        
        .about-picture .btn-panier {
            color: #fff;
        }

        .about-picture .description {
            font-size: 1.2em;
            text-wrap: wrap;
        }

        .paramtre-aboute {
            display: flex;
            flex-direction: row;
            gap: 75px;
            justify-content: center;
        }

        h4 {
            font-size: 1.3em;
            text-align: center;
            padding-bottom: 10px;
        }

        .give-note {
            margin: auto;
            padding-top: 30px;
            /* border: 1px solid #000; */
        }
        
        .give-note .btn-1 {
            padding: 15px;
            border: 1px solid #777;
            border-radius: 10px 0px 0px 10px;
        }
        .give-note .btn-5 {
            padding: 15px;
            border-radius: 0px 10px 10px 0px;
            border: 1px solid #777;
        }

        .give-note button {
            cursor: pointer;
            margin: -2px;
            padding: 15px;
            border: 1px solid #777;
        }

        .section-1 {
            padding: 100px;
        }

        /* h2 {
            text-align: center;
        } */

        .container-main .img-zoom {
            width: 100px;
            object-fit: contain;
            width: 100%;
            height: 450px;
            /* border: 1px solid #000; */
        }

        .category {
            color: green;
            position: relative;
            top: 15px;
            /* border-bottom: 2px solid #000; */
            /* text-align: center; */
            /* border: 1px solid #000; */
        }

        /* .panier {
            border: 1px solid #000;
        } */
    </style>
</head>
<body>
    <main>
    <main>
        <?php if($readedById): ?>
            <div class="container-main">
                <i class="category"><?= $readedById['categorie'] ?></i>
                <hr><h1><?= $readedById['nom_produit'] ?></h1>
            <div data-aos="fade-down">
                <div class="picture-container">
                    <a href="../Image/<?= $readedById['image'] ?>">
                        <img src="table-de-bord/uploads/<?= $readedById['image'] ?>" class="img-zoom" alt="">
                    </a>
                </div>
            </div>
            <div data-aos="fade-up">
                <div class="detail-picture">
                    <div class="div1">
                    <!-- <i>Est noté : 5</i> -->
                    <p class="price"><?= number_format($readedById['prix'], 0, '', '.') ?> fr</p>
                </div>
                <div class="about-picture">
                    <h2>À propos du produit</h2>
                    <div class="paramtre-aboute">
                        <i style="color: #3d3d3d">Taille : <?= $readedById['taille'] ?></i>
                        <i style="color: #3d3d3d">Couleur : <?= $readedById['couleur'] ?></i>
                        <i style="color: #3d3d3d">Origine : <?= $readedById['origine'] ?></i>                    
                    </div><hr>
                    <p class="description"><?= $readedById['description_produit'] ?></p>
                    <a href="#" class="panier" data-id="<?= $readedById['id'] ?>">
                        <button type="submit" class="btn-panier">Modification</button>
                        <button type="submit" class="btn-panier">Supprimer</button>
                    </a>
                </div>
            </div>
        </div>
        </div>
        <?php endif; ?>
    </main>
</body>
</html>

<style>    
    @media screen and (max-width: 527px) {
        
        /* .container-main {
            border: 1px solid #000;
            } */
            
        .about-picture .description {
            width: 57%;
            text-wrap: wrap;
            /* border: 1px solid #000; */
        }
        
        .about-picture .paramtre-aboute {
            width: 30px;
            gap: 10px;
        }

        
        .about-picture {
            align-items: center;
            background-color: #fff;
            /* border: 1px solid #000; */
        }
        
        /* .picture-container img {
            border: 10px solid #000;
        } */
    }

    @media screen and (max-width: 1000px) {
        header {
            position: absolute;
        }

    }

    @media screen and (max-width: 1060px) {
        .container-main {
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 45px;
        }
        
        /* hr {
            display: none;
            } */

            .picture-container .img-zoom {
            position: relative;
            left: 15%;
            object-fit: contain;
            width: 75%;
            height: 75%;
            /* border:1px solid #000; */
        }
        
        .about-picture {
            align-items: center;
            width: 320px;
            padding: 3%;
            /* border:1px solid #000; */
        }
        
        .detail-picture .div1 h1 {
            text-align: center;
            font-size: 2.5em;
            /* border:1px solid #000; */
        }

        .detail-picture .div1 {
            position: relative;
            top: 40px;
            left: 20%;
            align-items: center;
            width: 60%;
            /* border:1px solid #000; */
        }
        

        .about-picture .description {
            font-size: 1.2em;
            text-wrap: wrap;
        }
        
        .container-main .detail-picture {
            display: flex;
            flex-direction: column;
            /* justify-content: center; */
            gap: 40px;
            /* border:1px solid #000; */
        }
    }
</style>