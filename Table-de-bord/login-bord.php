<?php
// if(session_status() == PHP_SESSION_NONE){
//     session_start();
// }

// require_once __DIR__.'/Base-table-de-bord/base-bord.php';
// require_once __DIR__.'/Base-table-de-bord/commande-bord.php';

// $connexion = new Connexion();

// $erreur = '';

// if(isset($_POST['btn'])) {
//     if(empty($_POST['email']) || empty($_POST['mdp'])){
//         $erreur = "Veuillez remplir tous les champ";
//     } else {
//         $email = htmlspecialchars(strip_tags($_POST['email']));
//         $mdp = htmlspecialchars(strip_tags($_POST['mdp']));
        
//         $admin = LoginAdminFactory::LoginAdmin($connexion);
//         $data = ['email'=>$email, 'mdp'=>$mdp];
//         $msg = $admin->login($data);

//         if($msg){
//             $msg;
//         }
//     }
// }
// var_dump($_POST);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Table de bord</title>
    <style>

        body {
            font-family:'Gill Sans', 'Gill Sans MT', 'Trebuchet MS', sans-serif ;
        }

        h2 {
            text-align: center;
            font-size: 3em;
            text-wrap: nowrap;
        }

        .form2 {
            position: relative;
            top: 65px;
            width: 250px;
            margin: auto;
            height: 400px;
            /* border: 1px solid #000; */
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
        
        form input {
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

        .ctn-picture img {
            width: 500px;
            height: 550px;
            position: absolute;
            left: 31%;
            filter: blur(15px);
        }
    </style>
</head>
<body>
    <main>
        <div class="container">
            <div class="ctn-picture">
                <img src="../Image/fashionfusion--2.png" alt="">
            </div>
            <h2 data-aos="flip-left">Se connecter en tant qu'administrateur</h2>
            <div class="form2" data-aos="fade-right">
                <form method="POST" action="login-bord.php">
                    <div>
                        <label for="email">Email</label>
                        <!-- <input type="email" name="email"> -->
                         <input type="email" name="email" id="">
                    </div>
                    <div>
                        <label for="mdp">Mot de passe</label>
                        <!-- <input type="password" name="mdp"> -->
                        <input type="password" name="mdp" id="">
                    </div>
                        <button type="submit" name="btn">Se connecter</button>
                        <?php if(!empty($erreur)): ?>
                            <p style="color: red; text-align:center; position: relative; left: 45px; font-weight: bold;"><?= $erreur ?></p>
                        <?php endif; ?>
                        <?php if(!empty($msg)): ?>
                            <p style="color: red; text-align:center; position: relative; left: 45px; font-weight: bold;"><?= $msg ?></p>
                        <?php endif; ?>
                </form>
            </div>
        </div>
    </main>
</body>
</html>