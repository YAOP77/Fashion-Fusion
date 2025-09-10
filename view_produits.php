<?php
if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/header.php';
require_once __DIR__.'/Setting-Base/base.php';
require_once __DIR__.'/Setting-Base/commande.php';

if(isset($_GET['id'])  && is_numeric($_GET['id'])){
    $id_produit = $_GET['id'];
}
   
$connexion = new UsersReaded();
$readed = UsersReadedFactory::usersByID($connexion);

try {
    $readedByIdOne = $readed->readeById($id_produit);
    // var_dump($readedByIdOne);
} catch (PDOException $e) {
    echo 'Erreur : '.$e->getMessage();
}

$connexion = new GestionPanier();
$panier_achat = MyGestionPanierFactory::addOfPanier($connexion);

try {
    $ajouter = $panier_achat->addPanier($id_produit, $readedByIdOne['nom_produit'], $readedByIdOne['prix'], 1);
} catch (PDOException $e) {
    echo "Erreur :".$e->getMessage();
}

// var_dump($_GET)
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

        main {
            padding-top: 140px;
        }

        i {
            font-size: 1.3em;
        }

        .container-main {
            margin: 5px;
            display: flex;
            flex-direction: row;
            justify-content: center;
            gap: 210px;
            /* border: 1px solid #000; */
        }

        .container-main .detail-picture {
            position: relative;
            bottom: 35px;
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
            position: relative;
            left: 3em;
            object-fit: contain;
            width: 70%;
            height: 100%;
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
            border-radius: 15px;
            transition: 0.5s;
            border: 1px solid #000;
            position: relative;
            left: 30%;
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

        h2 {
            text-align: center;
        }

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

        .panier {
            color: #fff;
            font-weight: bold;
            /* width: 10px; */
            /* border: 1px solid #000; */
        }
    </style>
    <title>voir</title>
</head>
<body>
    <main>
        <?php if($readedByIdOne): ?>
            <div class="container-main">
            <div data-aos="fade-down">
                <div class="picture-container">
                    <a href="Table-de-bord/uploads/<?= $readedByIdOne['image'] ?>">
                        <img src="table-de-bord/uploads/<?= $readedByIdOne['image'] ?>" class="img-zoom" alt="">
                    </a>
                </div>
            </div>
            <div data-aos="fade-up">
                <div class="detail-picture">
                    <div class="div1">
                    <i class="category"><?= $readedByIdOne['categorie'] ?></i>
                    <hr><h1><?= $readedByIdOne['nom_produit'] ?></h1>
                    <!-- <i>Est noté : 5</i> -->
                    <p class="price"><?= number_format($readedByIdOne['prix'], 0, '', '.') ?> fr</p>
                </div>
                <div class="about-picture">
                    <h2>À propos du produit</h2>
                    <div class="paramtre-aboute">
                        <i style="color: #3d3d3d">Taille : <?= $readedByIdOne['taille'] ?></i>
                        <i style="color: #3d3d3d">Couleur : <?= $readedByIdOne['couleur'] ?></i>
                        <i style="color: #3d3d3d">Origine : <?= $readedByIdOne['origine'] ?></i>                    
                    </div><hr>
                    <p class="description"><?= $readedByIdOne['description_produit'] ?></p>
                    <button type="submit" name="panier" class="btn-panier">
                        <a href="#" class="panier" data-id="<?= $readedByIdOne['id'] ?>">
                            Ajouter au panier
                        </a>
                    </button>
                </div>
            </div>
        </div>
        </div>
        <?php endif; ?>
        <!-- <?php if(is_iterable($readedByIdOne)): ?>
        <?php endif; ?> -->
        <section class="section-1">
            <h2>Produits Similaires</h2>
        </section>
        <div id="message" style="display: none; background-color: green; color: white; padding: 10px; position: fixed; top: 10px; right: 10px; z-index: 1000;">
            Produit ajouté au panier !
        </div>
    </main>
</body>

<!-- SCRIPT AJAX -->
<script>
    $(document).ready(function(){
        $(".panier").click(function(event){
            event.preventDefault();
            var productId = $(this).data("id");
            $.post("view_produits.php", { id: productId }, function(response){
                $("#cart-count").text(response);
                $('#message').fadeIn().delay(2000).fadeOut();
            });
        });
    });
</script>

<!-- CDN JS AOS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>
</html>
<?php require_once __DIR__.'/footer.php' ?>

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
    <!-- <hr> -->
    <!-- <div class="give-note">
        <h4>Noté</h4>
        <button type="submit" name="1" class="btn-1" title="je note 1">1</button>
        <button type="submit" name="2" title="je note 2">2</button>
        <button type="submit" name="3" title="je note 3">3</button>
        <button type="submit" name="4" title="je note 4">4</button>
        <button type="submit" name="5" class="btn-5" title="je note 5">5</button>
    </div> -->