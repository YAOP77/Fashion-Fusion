<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/header-bord.php';
require_once __DIR__.'/Base-table-de-bord/base-bord.php';
require_once __DIR__.'/Base-table-de-bord/commande-bord.php';

$connexion = new Administrateur();

$readedAllUsers = AdminFactory::AdministrateurReadedUsers($connexion);
$readedUsers = $readedAllUsers->viewAllUsers();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family:'Gill Sans', 'Gill Sans MT','Trebuchet MS', sans-serif;
        }

        main {
            padding-top: 100px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        h1 {
            font-size: 2.7em;
            padding-bottom: 30px;
            text-align: center;
        }

        h3 {
            font-size: 1.5em;
            padding-bottom: 10px;
            color: #3d3d3d;
        }

        .container {
            position: relative;
            left: 50px;
            margin: auto;
            padding: 20px;
            width: 750px;
            display: flex;
            flex-direction: column;
            border-radius: 15px;
            border: 1px solid #ddd;
        }

        .container div {
            display: flex;
            flex-direction: row;
            gap: 1px;
        }

        .container div button {
            position: relative;
            right: 15px;
            margin: 10px;
            padding: 9px;
            color: #fff;
            transition: 0.7s;
            cursor: pointer;
            border: 1px solid #000;
            background-color: #000;
            border-radius: 7px;
        }

        .container div button:hover {
            background-color: #3d3d3d;
        }
    </style>
</head>
<body>
    <main>
        <h1>Utilisateurs inscrit</h1>
        <?php if(is_iterable($readedUsers)): ?>
        <?php foreach($readedUsers as $readed): ?>
            <div class="container">
                <h3><?= $readed['nom_utilisateur'] ?></h3>
                <ul>
                    <li>Email : <?= $readed['email'] ?></li>
                    <li>Numero : <?= $readed['numero'] ?></li>
                    <li>Date d'inscription : <?= $readed['created_at'] ?></li>
                </ul>
                <div>
                    <a href="">
                        <button>Envoyez un Email</button>
                    </a>
                    <a href="">
                        <button>Supprimer l'utilisateur</button>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </main>
</body>
</html>