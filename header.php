<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/Setting-Base/base.php';
require_once __DIR__.'/Setting-Base/commande.php';

$connexion = new Connexion();

if(isset($GET['search'])){
    $seach = urldecode($GET['search']);
    header("location: research.php?$search");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="./Image/fashionfusion--2.png" type="image/x-icon">
    <!-- CDN FONTAWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
    integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- JQUERY -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>accueil</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            list-style-type: none;
            text-decoration: none;
        }

        a {
            color: #000000;
        }
        
        header {
            font-family:'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
            background-color: #fff;
            position: fixed;
            width: 100%;
            box-shadow: 1px 1px 15px #000000;
            z-index: 10;
        }
        
        header .logo img {
            position: relative;
            left: 20px;
            height: 55px;
            width: 50px;
            z-index: 3;
        }

        .container-header ul li i,
        .container-header ul li a {
            transition: 0.5s;
        }

        .container-header ul li,
        .container-header ul li a:hover {
            color: #777;
        }

        header .container-header {
            padding: 5px;
            /* background-color: #ffd0d0; */
            display: flex;
            align-items: center;
            flex-direction: row;
            justify-content: space-between;
            gap: 20%;
            border: 1px solid #c4c4c4;
        }
        
        header form {
            margin-right: 115px;
            /* border: 1px solid #000000; */
        }
        
        header input {
            width: 25%;
            position: absolute;
            padding: 10px;
            border-radius: 30px;
            border: 1px solid #979797;
        }
        
        header .button-submit {
            height: 38px;
            width: 50px;
            left: 295px;
            position: relative;
            border-radius: 20px;
            cursor: pointer;
            transition: 0.5s;
            border: 1px solid #979797;
        }

        header .button-submit i {
            position: absolute;
            bottom: 11px;
            right: 10px;
        }

        header .button-submit:hover {
            background-color: #777;
        }

        header ul {
            position: relative;
            right: 30px;
            display: flex;
            gap: 50px;
        }
        
        .contact {
            color: #000000;
        }

        .short-menu {
            padding: 7px;
            position: relative;
            top: 4px;
            left: 30px;
            display: flex;
            justify-content: center;
        }

        .short-menu ul li a {
            position: relative;
            bottom: 5px;
            color: #000000;
            transition: 0.5s;
        }

        
        .short-menu ul li a:hover {
            color: #777;
        }
        
        .cat-menu .link-cath {
            color: #000;
            transition: 0.5s;
        }
        
        .short-menu ul .cat-menu ul li a {
            display: block;
            padding: 4px;
            text-wrap: nowrap;
            transition: 0.3s;
            /* border: 1px solid #000; */
        }
        
        .short-menu ul .cat-menu ul li a:hover {
            font-size: 1.1em;
            /* background-color: #000000; */
        }
        
        .cat-menu .link-cath:hover {
            color: #777;
        }

        .short-menu ul .cat-menu ul {
            background-color: #fff;
            width: 100px;
            padding: 20px;
            right: inherit;
            position: absolute;
            display: none;
            gap: 20px;
            box-shadow: -7px 7px 10px #777;
            flex-direction: column;
            /* border: 1px solid #000; */
        }
        
        .short-menu ul .cat-menu:hover ul {
            display: flex;
        }

        .bars-menu {
            display: none;
            font-size: 2.3em;
        }

        .logout .deco {
            color:rgb(223, 0, 0);
        }

        .logout .deco:hover {
            color:rgb(255, 71, 71);
        }

        .id-panier {
            font-weight: bold;
            position: relative;
            top: 5px;
            right: 10px;
            padding: 6px;
            color: #fff;
            font-size: 0.4em;
            font-weight: bold;
            background-color: #ff0000;
            border-radius: 410px;
            opacity: 1px;
            transition: 0.5s ease;
        }

        /* .id-panier:hover {
            font-size: 0.6em;
        } */
    </style>
</head>
<body>
    <header>
        <div class="container-header">
            <a href="accueil.php" class="logo">
                <img src="./Image/fashionfusion--4.png" alt="">
            </a>
            <form method="GET" action="research.php">
                <input type="search" name="search" id="" required>
                <button type="submit" class="button-submit"><i class="fa-search fa-solid fa-magnifying-glass" style="color: #000000;"></i></button>
            </form>
            <ul>
                <li><a href="panier-achat.php" id="cart-count"><i class="fa-panier fa-solid fa-cart-shopping fa-lg" style="color: #000000;"> <span class="id-panier"><?php if(isset($_SESSION['panier'])): ?> <?= array_sum($_SESSION['panier']) ?> <?php endif; ?></span></i></a></li>
                <li class="contact"><a href="contact.php">Nous contacter</a></li>
                <?php if(!isset($_SESSION['nom_utilisateur'])): ?>
                <li><a href="login.php"><i class="fa-solid fa-user" style="color: #000000;"></i></li></a>
                <?php endif; ?>
                <?php if(isset($_SESSION['nom_utilisateur'])): ?>
                    <li class="logout"><a href="logout.php" class="deco" title="se deconnecter">Deconnexion</a></li>
                <?php endif; ?>
            </ul>
            <div class="bars-menu">
                <a href=""><i class="fa-solid fa-bars" style="color: #000000;"></i></a>
            </div>
        </div>
        <div class="short-menu">
            <ul>
                <li><a href="accueil.php" class="accueil">Accueil</a></li>
                <li><a href="accueil.php#footer">À propos</a></li>
                <li class="cat-menu">
                    <a href="" class="link-cath">Catégories</a>
                    <ul>
                        <li><a href="t-shirts.php">T-shirts</a></li>
                        <li><a href="pants.php">pantalons</a></li>
                        <li><a href="shoes.php">chaussures</a></li>
                        <li><a href="bags.php">sacs</a></li>
                        <li><a href="watch.php">montres</a></li>
                    </ul>
                    <li><a href="../Fashion Fusion/Table-de-bord/accueil-bord.php">Espace admin</a></li>
                </li>
            </ul>
        </div>
    </header>
</body>
</html>

<style>
    @media screen and (max-width: 1000px) {

        .short-menu {
            display: none;
        }
        
        form {
            display: none;
        }

        .container-header ul {
            display: none;
        }

        .bars-menu {
            position: relative;
            right: 15px;
            display: inline-block;
            font-size: 2.3em;
        }
    }
</style>