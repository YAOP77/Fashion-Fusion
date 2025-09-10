<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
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
        }

        footer {
            margin-bottom: -300px;
            padding: 10px;
            background-color: #000;
            color: #fff;
            font-family:'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif ;
        }

        h3 {
            padding-bottom: 10px;
        }

        ul li {
            list-style: none;
            color: #fff;
        }

        /* ul li a {
            color: #fff;
        } */

        .container-footer {
            position: relative;
            top: 50px;
            display: flex;
            flex-direction: row;
            justify-content: space-around;
        }

        .container-footer .speed-link ul a {
            color: #fff;
        }

        .container-footer .speed-link ul {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .container-footer .div-dm ul {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .container-footer .div-dm ul li a {
            color: #fff;
        }

        .create {
            padding-top: 80px;
            text-align: center;
        }

        .div-dm div ul li a {
            transition: 0.5s;
        }

        .div-dm div ul li a:hover {
            color: #777;
        }

        .speed-link ul li {
            transition: 0.5s;
        }

        .speed-link ul li:hover {
            color: #777;
        }

        i {
            padding-right: 7px;
        }
    </style>
    <title>footer</title>
</head>
<body>
    <footer id="footer">
        <div class="container-footer">
            <div class="apropos" style="width: 300px">
                <h3>À propos de nous</h3>
                <p>
                    Bienvenue chez Fashion Fusion, votre destination ultime
                    pour des vêtements tendance et élégants. Nous croyons que chaque personne
                    mérite de se sentir unique et confiante dans ses tenues. Chez Fashion Fusion,
                    nous vous proposons une sélection soigneusement choisie de vêtements de haute qualité,
                    adaptés à tous les styles et toutes les occasions.
                    Explorez notre collection et trouvez les pièces parfaites pour exprimer votre style.
                </p>
            </div>
            <?php if(!isset($_SESSION['nom_utilisateur'])): ?>
                <div class="speed-link">
                    <h3>Lien rapide</h3>
                <ul>
                    <a href="accueil.php">
                        <li>Accueil</li>
                    </a>
                    <a href="contact.php">
                        <li>Nous concater</li>
                    </a>
                    <a href="login.php">
                        <li>S'inscrire / Se connecter</li>
                    </a>
                </ul>
                <?php elseif(isset($_SESSION['nom_utilisateur'])): ?>
                    <div class="speed-link">
                        <h3>Lien rapide</h3>
                    <ul>
                        <a href="accueil.php">
                            <li>Accueil</li>
                        </a>
                        <a href="contact.php">
                            <li>Nous concater</li>
                        </a>
                    </ul>
                <?php endif; ?>
            </div>
            <div class="div-dm">
                <h3>Contactez-nous</h3>
                <div>
                    <ul>
                        <li>
                            <a href="#"><i class="fab fa-facebook"></i>facebook</a>
                        </li>
                        <li>
                            <a href="#"><i class="fab fa-instagram"></i>instagram</a>
                        </li>
                        <li>
                            <a href="#"><i class="fa-solid fa-envelope"></i>contact@votre-site.com</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <p class="create">© 2024, FashionFusion.com, Tous droits réservés.</p>
    </footer>
</body>
</html>

<style>
    @media screen and (max-width: 750px) {
        .container-footer {
            display: flex;
            flex-direction: column;
            gap: 60px;
            /* border: 10px solid #000; */
        }

        header {
            width: 100%;
            /* background-color: #fff; */
            /* border: 10px solid red; */
        }
    }
</style>