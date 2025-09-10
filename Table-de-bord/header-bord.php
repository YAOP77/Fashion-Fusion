<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/Base-table-de-bord/base-bord.php';
require_once __DIR__.'/Base-table-de-bord/commande-bord.php';
$connexion = new Connexion();

if(!isset($_SESSION['nom_utilisateur'])){
    header("location: login-bord.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CDN FONTAWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css"
    integrity="sha512-5Hs3dF2AEPkpNAR7UiOHba+lRSJNeM2ECkwxUIxC1Q/FLycGTbNapWXB4tP889k5T5Ju8fs4b1P5z/iB4nMfSQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        * {
            margin: 0;
            padding: 0;
            list-style-type: none;
            text-decoration: none;
        }

        body {
            font-family:'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
        }

        a {
            color: #000000;
        }
        
        header {
            font-family:'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif ;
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

        /* .container-header ul li,
        .container-header ul li a:hover {
            
        } */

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
        
        header .btn-submit {
            height: 38px;
            width: 50px;
            left: 295px;
            position: relative;
            border-radius: 20px;
            cursor: pointer;
            transition: 0.5s;
            border: 1px solid #979797;
        }

        header .btn-submit i {
            position: absolute;
            bottom: 11px;
            right: 10px;
        }

        header .btn-submit:hover {
            background-color: #777;
        }

        header ul {
            position: relative;
            right: 30px;
            display: flex;
            gap: 80px;
        }

        .bars-menu {
            display: none;
            font-size: 2.3em;
        }

        article {
            position: fixed;
            padding: 50px;
            height: 100vh;
            margin: 20px;
            top: 4%;
            right: 80%;
            border: 1px solid #000000;
            box-shadow: 7px 7px 10px #777;
        }
        
        article .div-article ul {
            display: flex;
            flex-direction: column;
            text-wrap: nowrap;
            /* border: 1px solid #000000; */
        }
        
        article .div-article ul li {
            align-items: center;
            text-align: center;
            /* border: 1px solid #000000; */
        }
        
        .hz {
            width: 130%;
            position: relative;
            bottom: 22px;
            right: 35px;
            font-size: 1.8em;
            padding: 15px;
            color: #fff;
            background-color: #000000;
            /* border: 1px solid #000000; */
        }

        article .div-article ul li a {
            position: relative;
            right: 27px;
            height: 20px;
            width: 128%;
            margin: 2px;
            padding: 10px;
            display: block;
            font-size: 1.1em;
            transition: 0.5s ease;
            /* border: 1px solid #000000; */
        }

        article .div-article ul li a:hover {
            translate:calc(10px);
            color: #3d3d3d;
            /* transform: scaleX(10px); */
            /* background-color: #000000; */
        }

        hr {
            width: 170px;
            border: 2px solid #000000;
        }

        .fa-solid {
            font-size: 1.2em;
        }

        .div-article .li-cat {
            width: 90%;
        }

    </style>
    <title>Document</title>
</head>
<body>
<header>
        <div class="container-header">
            <a href="../Table-de-bord/accueil-bord.php" class="logo">
                <img src="../Image/fashionfusion--4.png" alt="">
            </a>
            <ul>
                <li><a href="#"><i class="fa-solid fa-envelope"></i></a></li>
                <!-- <li class="contact"><a href="contact.php">Nous contacter</a></li> -->
                <!-- <li><a href="../Table de bord/login-bord.php">Se connecter</li></a> -->
                <?php if(isset($_SESSION['nom_utilisateur'])): ?>
                    <li><a href="logout-bord.php" style="color: #ff0000;">Deconnexion</li></a>
                <?php endif; ?>
            </ul>
            <div class="bars-menu">
                <a href=""><i class="fa-solid fa-bars" style="color: #000000;"></i></a>
            </div>
        </div>
    </header>
    <article>
        <div class="div-article">
            <ul>
                <li class="hz">Dashbord</li>
                <li><a href="accueil-bord.php">Voir tout les produits</a></li>
                <li><a href="view-users.php">Voir utilisateurs inscrit</a></li>
                <li><a href="add_produits.php">Publier un Produit</a></li>
                <li><a href="">Voir les commande</a></li>
                <li>
                    <a href="/">Catégories</a>
                    <ul>
                        <li class="li-cat">A</li>
                        <li class="li-cat">B</li>
                        <li class="li-cat">C</li>
                        <li class="li-cat">D</li>
                    </ul>
                </li>
            </ul>
        </div>
    </article>
</body>
</html>

<style>

    @media screen and (max-width: 1300px) {
        .div-article {
            display: none;
        }

        article {
            display: none;
        }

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

    /* @media screen and (max-width: 1000px) {

    } */
</style>