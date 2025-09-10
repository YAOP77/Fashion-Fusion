<?php
require_once __DIR__.'/header.php';
require_once __DIR__.'/Setting-Base/base.php';
require_once __DIR__.'/Setting-Base/commande.php';

$connexion = new UsersReaded();
$readedByShirts = UsersReadedFactory::usersShirt($connexion);

$readedShirts = $readedByShirts->readeTShirt();
// var_dump($readedShirts)
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- CDN AOS -->
        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family:'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif ;
        }

        h1 {
            font-size: 2.1em;
            position: absolute;
            bottom: 300px;
            left: 21%;
            color: #000;
            text-wrap: wrap;
            text-shadow: 7px 10px 15px #3d3d3d;
            /* border: 1px solid #000; */
        }

        .section1 {
            background-color: #f7f9fc;
            padding: 50px;
            background-image: url("./Image/Gif/t-shirt6.gif");
            background-position: center -7px;
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-size: contain;
        }

        .section2 {
            padding: 75px;
            display: flex;
            gap: 30px;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: center;
        }

        .cart-container {
            display: flex;
            flex-direction: column;
            gap: 1px;
            margin-top: 40px;
            margin-left: 20px;
            width: 300px;
            height: 420px;
            border: 1px solid #ccc;
        }
        
        .cart-container .btn-panier {
            font-weight: bold;
            background-color: #000;
            border: 1px solid #000;
            color: #fff;
            border-radius: 10px;
            padding: 10px;
            transition: 0.5s;
            cursor: pointer;
            font-family:'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif;
        }

        .cart-container .btn-panier:hover {
            background-color: #2E2E2E;
            border: 1px solid #2E2E2E;
        }
        
        .cart-container .category div {
            display: flex;
            flex-direction: column;
            position: relative;
            justify-content: center;
        }
        
        .category {
            position: relative;
            top: 45px;
            height: 40px;
            display: flex;
            flex-direction: row;
            gap: 40px;
            align-items: center;
            justify-content: space-around;
            /* border: 1px solid #000; */
        }
        
        .cart-container .cart-info .prix {
            text-wrap: nowrap;
            font-weight: bold;
            color: #3d3d3d;
            font-size: 1.5em;
        }
        
        .cart-info {
            position: relative;
            top: 25px;
            height: 50px;
            margin: auto;
            display: flex;
            flex-direction: flex;
            align-items: center;
            justify-content: space-around;
            gap: 30px;
            width: 260px;
            /* border: 1px solid #000; */
        }

        h2 {
            font-size: 2em;
            position: absolute;
            bottom: 40px;
            text-align: center;
            /* border-bottom: 2px solid #000; */
        }

        .hr {
            border: 1px solid #000;
            width: 270px;
            margin: auto;
        }

        .cart-container .picture-zoom {
            object-fit: contain;
            position: relative;
            left: 43px;
            width: 220px;
            height: 270px;
            position: relative;
            top: 10px;
            transition: 0.4s ease;
        }

        .cart-container .picture-zoom:hover {
            transform: scale(1.1);
        }
    </style>
    <title>T-shirts</title>
</head>
<body>
    <main>
        <section class="section1">
            <h1>Exprimez votre style avec nos T-shirts uniques.</h1>
            <br><br><br><br>
            <br><br><br><br>
            <br><br><br><br>
            <br><br><br><br>
            <br><br><br><br>
        </section>
        <section class="section2">
            <h2>T-Shrits</h2>
            <?php if(is_iterable($readedShirts)): ?>
                <?php foreach($readedShirts as $readed): ?>
                    <div data-aos="fade-up">
                    <div class="cart-container">
                        <a href="view_produits.php?id=<?= $readed['id'] ?>" class="link-picture">
                            <div>
                                <img src="table-de-bord/uploads/<?= $readed['image'] ?>" alt="" class="picture-zoom">
                                <div class="cart-info">
                                    <h3><?= $readed['nom_produit'] ?></h3>
                                    <p class="prix"><?= number_format($readed['prix'], 0, '', '.') ?> fr</p>
                                </div>
                            </div>
                            <div class="category">
                                <div style="height: 2px">
                                    <i style="color: green;"><?= $readed['categorie'] ?></i><hr>
                                    <!-- <p>Note : <i>5</i></p> -->
                                </div>
                                <a href="contact.php">
                                    <button type="submit" class="btn-panier" title="ajouter au panier">Ajouter au panier</button>
                                </a>
                            </div>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
    <!-- CDN JS AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
<?php require_once __DIR__.'/footer.php'; ?>

<style>

    @media screen and (max-width: 1471px) {
        h1{
            font-size: 1.9em;
            position: absolute;
            text-align: center;
            top: 240px;
        }

        /* h2 {
            position: absolute;
            bottom: 95px;
        } */
    }

    @media screen and (max-width: 855px) {
        h1{
            font-size: 1.9em;
            position: absolute;
            right: 5%;
            top: 170px;
        }

        /* h2 {
            position: absolute;
            bottom: 450px;
            text-align: center;
            border: 1px solid red;
        } */
    }

    @media screen and (max-width: 990px) {
        h1 {
            font-size: 1.9em;
            position: absolute;
            left: 15%;
            bottom: 310px;
        }
    }

    /* @media screen and (max-width: 400px) {

        h2 {
            position: relative;
            top: 125px;
            text-align: center;
            border: 1px solid red;
        }
    } */

    @media screen and (max-width: 550px) {
        h1{
            font-size: 1.9em;
            position: absolute;
            left: 15%;
            top: 170px;
        }

        /* h2 {
            position: relative;
            top: 15px;
            text-align: center;
            border: 1px solid red;
        } */
    }

    @media screen and (max-width: 530px) {
        .cart-container {
            position: relative;
            right: 6%;
            /* background-color: red; */
        }

        /* .prix {
            border: 1px solid #000;
        } */
    }
</style>