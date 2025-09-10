<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/header.php';
require_once __DIR__.'/Setting-Base/base.php';
require_once __DIR__.'/Setting-Base/commande.php';

// $connexion = new GestionPanier();
// $readedPanier = GestionPanierFactory::readeAllPanier($connexion);

// $readedAllPaniers = $readedPanier->readePanier();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <title>Panier d'achat</title>
    <style>

        body {
            font-family:'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif ;
        }

        h1 {
            position: relative;
            top: 150px;
            text-align: center;
        }

        table {
            margin: auto;
            position: relative;
            top: 200px;
            width: 90%;
            border-collapse: collapse;
        }
        
        th {
            padding: 8px;
            text-align: center;
        }
        
        td {
            padding: 18px;
            text-align: center;
            border-top: 2px solid #ccc;
        }
        
        thead {
            padding: 30px;
        }

        th {
            text-align: center;
            padding: 20px;
            background-color: #000;
            color: #fff;
        }
        
        img {
            width: 50px;
            height: auto;
        }
        
        .total-row {
            font-weight: bold;
            border-top: 2px solid #ccc;
        }

        .action-icon {
            cursor: pointer;
            color: red;
        }

        .container-btn {
            text-align: center;
        }

        .total {
            font-size: 1.4em;
            text-align: left;
        }

        .qt {
            padding: 5px;
        }

        .btn-perso {
            padding: 13px;
            cursor: pointer;
            border-radius: 3px;
            transition: 0.5s ease;
            /* background-color: #000; */
            border: 1px solid #ccc;
        }
        
        .btn-perso:hover {
            background-color: #ccc;
            border: 1px solid #000;
        }

        .action-icon {
            font-size: 1.5em;
        }
    </style>
</head>
<body>
    <h1>Vos commandes</h1>
    <?php if($readedAllPaniers):?>
    <?php foreach($readedAllPaniers as $allPanier): ?>
        <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Image</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <!-- Exemple de ligne de produit -->
            <tr>
                <td><?= $allPanier['id'] ?></td>
                <td><img src="table-de-bord/uploads/<?= $allPanier['image'] ?>" alt="Produit <?= $allPanier['id'] ?>"></td>
                <td><?= $allPanier['nom_produit'] ?></td>
                <td><?= number_format($allPanier['prix'], 0, '', '.') ?> fr</td>
                <td class="container-btn">
                    <a href="" data-id="decrement" class="btn-decrement"><button class="btn-perso" name="descrement"><i class="fa-solid fa-minus" style="color: #000000;"></i></button></a>
                    <span class="qt"><?= $allPanier['quantiter'] ?></span>
                    <a href="" data-id="increment" class="btn-increment"><button class="btn-perso" name="increment"><i class="fa-solid fa-plus" style="color: #000000;"></i></button></a>
                </td>
                <td><span class="action-icon"><i class="fa-solid fa-trash" style="color: #f00000;"></i></span></td>
            </tr>
            <!-- Ajoutez d'autres lignes de produit ici -->
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="5" class="total">Total :</td>
                <td>38000 $</td>
            </tr>
        </tfoot>
    </table>
    <?php endforeach; ?>
    <?php else: ?>
        <p style="color: #f00000; text-align: center; font-weight: bold; position: relative; top: 160px;">Votre panier est vide</p>
    <?php endif; ?>
</body>
</html>

<!-- SCRIPT AJAX -->
