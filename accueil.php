<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/header.php';
require_once __DIR__.'/Setting-Base/base.php';
require_once __DIR__.'/Setting-Base/commande.php';

$connexion = new Users();
$utilisateur = UsersReadedFactory::usersAll($connexion);
$readedAll = $utilisateur->readeAll();
?>

<!DOCTYPE html>
<html lang="fr">
<!-- CDN FONTAWESOME -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- CDN AOS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>

        body {
            font-family:'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif;
        }

        main {
            padding-top: 70px;
        }

        .section1 {
            padding: 110px;
            background-image: url("Image/d9.gif");
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
        }
        
        .section1 div {
            position: relative;
            top: 60px;
            display: flex;
            align-items: center;
            flex-direction: column;
            justify-content: space-between;
            gap: 270px;
            /* border: 3px solid #000; */
        }
        
        h1 {
            font-family:'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif;
            font-size: 3.1em;
            text-align: center;
            color: #fff;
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
            gap: 10px;
            padding-top: 30px;
            padding-bottom: 50px;
            justify-content: center;
            /* border: 1px solid #000; */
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
            position: absolute;
            top: 670px;
            text-align: center;
        }

        .div {
            width: 350px;
            /* border: 1px solid #000; */
        }

        h4 {
            height: 10px;
            position: relative;
            bottom: 120px;
            color:rgb(250, 250, 250);
            border: 1px solid #000;
        }

        /* h4 span {
            font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif ;
            font-size: 1.2em;
            color: #ff0000;
        } */

        /* .i-bas {
            position: relative;
            bottom: 20px;
            left: 90px;
        } */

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
    <title>accueil</title>
</head>
<body>
    <main>
        <section class="section1">
            <div>
                <h1 data-aos="fade-left">Soyez unique, soyez vous-même.</h1>
                <a href="#section2" class="ancre-section2">
                    <i class="i-bas fa-solid fa-down-long fa-bounce fa-xl" style="color: #ffffff;"></i>
                </a>
            </div>
        </section>
        <section class="section2" id="section2">
            <h2>Meilleures de la ventes en vêtements, chaussures et bijoux</h2>
            <?php if(is_iterable($readedAll)): ?>
            <?php foreach($readedAll as $readed): ?>
                <div class="div" data-aos="fade-up">
                    <div class="cart-container">
                    <!-- À MODIFIER -->
                        <a href="view_produits.php?id=<?= $readed->id ?>">
                            <div>
                                <img src="table-de-bord/uploads/<?= $readed->image ?>" class="picture-zoom" alt="">
                                <div class="cart-info">
                                    <h3><?= strtoupper($readed->nom_produit) ?></h3>
                                    <p class="prix"><?= $readed->prix ?> fr</p>
                                </div>
                            </div>
                            <div class="category">
                                <div style="height: 2px;">
                                    <i style="color: green;"><?= $readed->categorie ?></i><hr>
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
    <!-- CDN JS AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>

<?php require_once __DIR__.'/footer.php'; ?>

<style>
    @media screen and (max-width: 989px) {
        h2 {
            position: absolute;
            top: 735px;
            text-align: center;
        }
    }

    @media screen and (max-width: 970px) {
        h2 {
            position: absolute;
            top: 735px;
            text-align: center;
        }
    }

    @media screen and (max-width: 700px) {
        .cart-container {
            position: relative;
            right: 5%;
            /* background-color: red; */
        }

        h2 {
            position: absolute;
            top: 885px;
            text-align: center;
        }

        /* .prix {
            border: 1px solid #000;
        } */
    }

    @media screen and (max-width: 700px) {
        h2 {
            position: absolute;
            top: 755px;
            text-align: center;
        }
        
        @media screen and (max-width: 652px) {
            h2 {
                position: absolute;
                top: 780px;
                text-align: center;
            }
        }
        
        @media screen and (max-width: 643px) {
            h2 {
                position: absolute;
                top: 795px;
                text-align: center;
            }
        }

        @media screen and (max-width: 524px) {
            h2 {
                position: absolute;
                top: 835px;
                text-align: center;
            }
        }

        @media screen and (max-width: 543px) {
            h2 {
                position: absolute;
                top: 835px;
                text-align: center;
            }
        }

        @media screen and (max-width: 497px) {
            h2 {
                position: absolute;
                top: 875px;
                text-align: center;
            }
        }

        @media screen and (max-width: 477px) {
            h2 {
                position: absolute;
                top: 875px;
                text-align: center;
            }
        }
    }
</style>