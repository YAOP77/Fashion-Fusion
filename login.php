<?php
ob_start();

if(session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/header.php';
require_once __DIR__.'/Setting-Base/base.php';
require_once __DIR__.'/Setting-Base/commande.php';

if (isset($_SESSION['nom_utilisateur'])) {
    header("Location: accueil.php");
    exit();
}

$connexion = new Connexion();

$erreur1 = '';
$erreur2 = '';

if(isset($_POST['btn1'])){
    if(empty($_POST['nom_utilisateur']) || empty($_POST['email']) || empty($_POST['numero']) || empty($_POST['mdp']) || empty($_POST['cmdp'])){
        $erreur1 = "Veuillez remplir tous les champs";
    
        } else {
            if($_POST['mdp'] != $_POST['cmdp']){
                $erreur1 = "Les mots de passe ne correspondent pas";
            } else {

            $nom = htmlspecialchars(strip_tags($_POST['nom_utilisateur']));
            $email = htmlspecialchars(strip_tags($_POST['email']));
            $number = htmlspecialchars(strip_tags($_POST['numero']));
            $mdp = htmlspecialchars(strip_tags($_POST['mdp']));
    
            $utilisateurs = UsersFactory::createUsers($connexion);
            $data = ['nom_utilisateur'=> $nom, 'email'=> $email, 'numero'=> $number, 'mdp'=> $mdp];
            $msg1 = $utilisateurs->create($data);
            header("location: accueil.php");
    
            if($msg1){
                $msg1;
            }
        }
    }
}

if(isset($_POST['btn2'])){
    if(empty($_POST['email']) || empty($_POST['mdp'])){
        $erreur2 = "Veuillez remplir tous les champs";
    } else {
        $email = htmlspecialchars(strip_tags($_POST['email']));
        $mdp = htmlspecialchars(strip_tags($_POST['mdp']));

        $utilisateurs = UsersFactory::loginUsers($connexion);
        $data = ['email'=> $email, 'mdp'=> $mdp];

        $msg2 = $utilisateurs->login($data);
        // header("location: accueil.php");

        if($msg2){
            $msg2;
        }
    }
}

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
            /* padding-top: 180px; */
            padding: 140px;
        }

        .container-forms {
            display: flex;
            flex-direction: row;
            justify-content: center;
            gap: 260px;
        }
        
        .form1 {
            height: 400px;
        }
        
        .border {
            border-right: 2px solid #000;
        }

        .form1 form {
            width: 300px;
            height: 350px;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form1 h2 {
            text-align: center;
            position: relative;
            left: 50px;
            margin-bottom: 10px;
        }
        
        .form1 form input {
            padding: 3px;
            width: 396px;
            height: 25px;
        }
        
        .form1 form button {
            width: 405px;
            padding: 7px;
            /* height: 170px; */
            color: #fff;
            font-size: 1.1em;
            background-color: #000;
            font-family:'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif ;
            /* letter-spacing: 2px; */
            border-radius: 7px;
            border: 1px solid #000;
            transition: 0.5s;
            cursor: pointer;
        }

        .form1 form button:hover {
            background-color: #2E2E2E;
            border: 1px solid #2E2E2E;
        }

        /* FORM 2 */

        .form2 {
            height: 400px;
        }
        
        .border {
            border-right: 2px solid #000;
        }

        .form2 form {
            position: relative;
            right: 90px;
            width: 300px;
            height: 350px;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .form2 form h2 {
            text-align: center;
            position: relative;
            left: 50px;
            margin-bottom: 30px;
        }
        
        .container-forms form input {
            margin-top: 3px;
            padding: 3px;
            width: 396px;
            height: 25px;
        }
        
        .form2 form button {
            width: 405px;
            padding: 7px;
            /* height: 170px; */
            color: #fff;
            font-size: 1.1em;
            background-color: #000;
            font-family:'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif ;
            /* letter-spacing: 2px; */
            border-radius: 7px;
            border: 1px solid #000;
            transition: 0.5s;
            cursor: pointer;
        }

        .form2 form button:hover {
            background-color: #2E2E2E;
            border: 1px solid #2E2E2E;
        }

        .container-forms .form1 form label {
            text-wrap: nowrap;
            /* border: 1px solid #000; */
        }
        
    </style>
    <title>Se connecter / S'inscrire</title>
</head>
<body>
    <main>
        <div class="container-forms">
            <div class="form1"  data-aos="fade-left">
                <h2 data-aos="flip-left">S'inscrire</h2>
                <form method="POST" action="login.php">
                    <div>
                        <label for="nom_utilisateur">Nom utilisateur</label>
                        <input type="text" name="nom_utilisateur">
                    </div>

                    <div>
                        <label for="email">Email</label>
                        <input type="email" name="email">
                    </div>
                    <div>
                        <label for="numero">Numero</label>
                        <input type="number" name="numero">
                    </div>
                    <div>
                        <label for="mdp">Mot de passe</label>
                        <input type="password" name="mdp">
                    </div>
                    <div>
                        <label for="cmdp">Confirmer votre de mot de passe</label>
                        <input type="password" name="cmdp">
                    </div>
                    <button type="submit" name="btn1">S'inscrire</button>
                    <?php if(!empty($erreur1)): ?>
                        <p style="text-align: center; font-weight: bold; color: red"><?= $erreur1 ?></p>
                    <?php endif; ?>
                    <?php if(!empty($msg1)): ?>
                        <p style="text-align: center; font-weight: bold; color: red"><?= $msg1 ?></p>
                    <?php endif; ?>
                </form>
            </div>
            <div class="border">
            </div>
            <div class="form2" data-aos="fade-right">
                <form method="POST" action="login.php">
                    <h2 data-aos="flip-left">Se connecter</h2>
                    <div>
                        <label for="email">Email</label>
                        <input type="email" name="email">
                    </div>
                    <div>
                        <label for="mdp">Mot de passe</label>
                        <input type="password" name="mdp">
                    </div>
                    <button type="submit" name="btn2">Se connecter</button>
                    <?php if(!empty($erreur2)): ?>
                        <p style="text-align: center; font-weight: bold; color: red; position: relative; left: 10px;"><?= $erreur2 ?></p>
                    <?php endif; ?>
                    <?php if(!empty($msg2)): ?>
                        <p style="text-align: center; font-weight: bold; color: red; position: relative; left: 10px;"><?= $msg2 ?></p>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </main>
    <!-- CDN JS AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>

<?php
require_once __DIR__.'/footer.php';
?>

<style>

    @media screen and (max-width: 490px) {
    main {
        padding: 100px;
    }

    .container-forms .form1 h2 {
        position: relative;
        left: 90px;
        text-wrap: nowrap;
    }

    .container-forms .form2 h2 {
        position: relative;
        left: 90px;
        text-wrap: nowrap;
    }

    .container-forms .form1 form {
        position: relative;
        right: 5px;
        width: 200px;
        /* border: 1px solid #000; */
    }

    .container-forms .form1 form input {
        width: 300px;
        /* border: 1px solid #000; */
    }

    .container-forms .form2 form {
        position: relative;
        right: 180px;
        width: 90px;
        /* border: 1px solid #000; */
    }
    
    .container-forms .form2 form input {
        width: 300px;
        /* border: 1px solid #000; */
    }

    .container-forms .form1 form button {
        width: 308px;
        /* border: 1px solid #000; */
    }

    .container-forms .form2 form button {
        width: 308px;
        /* border: 1px solid #000; */
    }

    .form2 form button {
        width: 100px;
        /* border: 1px solid #000; */
    }

    .border {
        display: none;
    }
}

    @media screen and (max-width: 600px) {  

    .form1 form input {
        width: 340px;
        /* border: 1px solid #000; */
    }

    .form2 form input {
        width: 340px;
        /* border: 1px solid #000; */
    }

    .form1 form button {
        width: 350px;
        /* border: 1px solid #000; */
    }

    .form2 form button {
        width: 350px;
        /* border: 1px solid #000; */
    }

    .border {
        display: none;
    }
}
       
    @media screen and (max-width: 835px) {
        .form1 {
            position: relative;
            right: 80px;
            width: 20px;
            /* border: 1px solid #000; */
        }
        
        .border {
            display: none;
        }

        .form2 form {
            position: relative;
            right: 170px;
            /* border: 1px solid #000; */
        }

    }

    @media screen and (max-width: 1000px) {
        header {
            position: absolute;
        }
    }

    @media screen and (max-width: 1300px) {

        .container-forms {
            position: relative;
            left: 20%;
            width: 127px;
            display: flex;
            flex-direction: column;
            gap: 70px;
            justify-content: center;
            /* border: 1px solid #000; */
        }

        .border {
            display: none;
        }

        .form1 h2 {
            position: relative;
            left: 130px;
        }
        
        .form2 {
            padding-top: 100px;
            position: relative;
            left: 90px;
        }
    }
</style>