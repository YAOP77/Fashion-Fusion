<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/header.php';
require_once __DIR__.'/Setting-Base/base.php';
require_once __DIR__.'/Setting-Base/commande.php';

$rechercher = $_GET['search'];
$connexion = new UsersReaded();
$user_search = UsersReadedFactory::UserSearch($connexion);
$data = $rechercher;

try {
    $results = $user_search->search($data);
    // var_dump($results);
    } catch (PDOException $e) {
        echo 'Erreur : '.$e->getMessage();
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>

        a {
            text-decoration: none;
            color: #000;
        }

        body {
            font-family:'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif;
        }

        main {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        h1 {
            color: #000;
            width: 300px;
            position: relative;
            top: 130px;
            margin: auto;
            text-wrap: nowrap;
            /* text-align: center; */
            /* border: 1px solid #000; */
        }

        h2 {
            font-size: 1.4em;
        }

        .container-main {
            height: 200px;
            position: relative;
            top: 170px;
            margin: auto;
            width: 80%;
            transition: 0.4s ease;
            border: 1px solid #777;
        }
        
        .info-search {
            display: flex;
            flex-direction: row;
            gap: 70px;
            justify-content: space-around;
        }

        .info-search .cart-info {
            position: relative;
            top: 30px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        
        .info-search img {
            position: relative;
            top: 20px;
            left: 20px;
            height: 150px;
            width: 200px;
        }

        .link-search .container-main:hover {
            /* padding: 2px; */
            transform: scale(1.1);
            box-shadow: 7px 7px 10px #3d3d3d;
        }

        .desc p {
            text-wrap: wrap;
            height: 50px;
            width: 370px;
            color: #777;
            font-size: 1.1em;
            /* border: 1px solid #000; */
        }

        .null-result {
            position: relative;
            top: 250px;
            text-align: center;
            color: #ff0000;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <main>
        <h1>Recherche de : <i style="color:#4c4c4c; text-shadow: 7px 7px 10px #777;"><?= $rechercher ?></i></h1>
        <?php if($results): ?>
        <?php foreach($results as $reseach): ?>
            <a href="view_produits.php?id=<?= $reseach['id'] ?>" class="link-search">
                <div class="container-main">
                    <div class="info-search">
                        <img src="table-de-bord/uploads/<?= $reseach['image'] ?>" alt="">
                        <div class="cart-info">
                            <h2><?= $reseach['nom_produit'] ?></h2>
                            <p class="desc"><?= substr($reseach['description_produit'], 0, 200) ?></p>
                            <i style="font-weight: bold; color:green"><?= $reseach['categorie'] ?></i>
                        </div>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
        <?php else: ?>
            <p class="null-result">Aucun resultat trouver avec <?= $rechercher ?></p>
        <?php endif; ?>
    </main>
</body>
</html>