<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

require_once __DIR__.'/header-bord.php';
require_once __DIR__.'/Base-table-de-bord/base-bord.php';
require_once __DIR__.'/Base-table-de-bord/commande-bord.php';

$connexion = new Administrateur();

// if(!isset($_SESSION['nom_utilisateur'])){
//     header("location: login-bord.php");
//     exit();
// }

// if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
//     $erreur = "Aucun fichier ou erreur lors de l'upload.";
//     var_dump($_FILES);
// } else {
//     echo "Fichier reçu : ";
//     var_dump($_FILES['image']);
// }

if(isset($_POST['submit'])) {
    if(empty($_POST['nom_produit']) || empty($_POST['prix']) || empty($_POST['categorie']) || empty($_POST['taille']) || empty($_POST['couleur']) || empty($_POST['origine']) || empty($_POST['description_produit']) || !isset($_FILES['image'])) {
        $erreur = "Veuillez remplir tous les champs";
    } else {
        if($_POST['categorie'] === 'aucun') {
            $erreur = "Veuillez choisir une categorie";
        } else {
            $nom= htmlspecialchars(strip_tags($_POST['nom_produit']));
            $image= htmlspecialchars(strip_tags($_FILES['image']['name']));
            $prix= htmlspecialchars(strip_tags($_POST['prix']));
            $categorie= htmlspecialchars(strip_tags($_POST['categorie']));
            $taille= htmlspecialchars(strip_tags($_POST['taille']));
            $couleur= htmlspecialchars(strip_tags($_POST['couleur']));
            $origine= htmlspecialchars(strip_tags($_POST['origine']));
            $description= htmlspecialchars(strip_tags($_POST['description_produit']));
    
            if($_FILES['image']['error'] === 0){
                if($_FILES['image']['size'] > 2000000) {
                    $erreur = "l'image ne doit pas dépasser 2Mo";
                } else {
                    $file_info = pathinfo($_FILES['image']['name']);
                    $extension = $file_info['extension'];
                    $extension_valide = ['jpg', 'jpeg', 'png'];
                    
                    if(!in_array($extension, $extension_valide)){
                        $erreur = "L'extension {$extension} est non valide";
                    } else {
                        $file = __DIR__.'/uploads/';
                        
                        if (!is_dir($file)) {
                            mkdir($file, 0777, true);
                        } else {
                            try {
                                move_uploaded_file($_FILES['image']['tmp_name'], $file.basename($_FILES['image']['name']));
                                $administrateur = AdminFactory::AdministrateurCreate($connexion);
                                $data = [
                                    'nom_produit' => $nom,
                                    'image' => $image,
                                    'prix' => $prix,
                                    'categorie' => $categorie,
                                    'taille' => $taille,
                                    'couleur' => $couleur,
                                    'origine' => $origine,
                                    'description_produit' => $description
                                ];
                                
                                $administrateur->create($data);
                                $success = "Produit ajouté avec succès";
                            } catch (PDOException $e) {
                                $erreur = "Erreur lors de l'upload de l'image : " . $e->getMessage();
                            }
                        }
                    }
                }
            } else {
                $erreur = "Une erreur est subvenu lors du chargement";
            }
        }
    }
}

// echo 'upload_max_filesize = ' . ini_get('upload_max_filesize') . '<br>';
// echo 'post_max_size = ' . ini_get('post_max_size') . '<br>';
// echo 'max_file_uploads = ' . ini_get('max_file_uploads') . '<br>';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        main {
            padding-top: 150px;
        }

        h2 {
            width: 400px;
            padding: 30px;
            text-align: center;
            font-size: 2.3em;
            /* border: 1px solid #000; */
        }

        .container {
            position: relative;
            bottom: 60px;
            margin: auto;
            width: 350px;
            /* border: 1px solid #000; */
        }

        .container form label {
            font-weight: bold;
        }

        .container form {
            display: flex;
            flex-direction: row;
        }

        .container form input {
            width: 500px;
            height: 37px;
            padding: 3px;
            font-weight: bold;
            font-size: 1em;
            border: 1px solid #ccc;
        }
        
        .container form input[type="file"] {
            width: 495px;
            height: 27px;
            padding: 5px;
            cursor: pointer;
            border: 1px solid #ccc;
        }
        
        .container form textarea {
            padding: 3px;
            width: 500px;
            height: 70px;
            border: 1px solid #ccc;
        }
        
        .container form select {
            width: 508px;
            height: 50px;
            border: 1px solid #ccc;
        }

        .container form select option {
            font-size: 1.1em;
        }
        
        form fieldset {
            display: flex;
            flex-direction: column;
            gap: 2px;
            width: 400px;
            margin: auto;
            border: 1px solid #fff;
        }

        .container form button {
            margin-top: 10px;
            padding: 10px;
            width: 100%;
            color: #fff;
            transition: 0.5s;
            cursor: pointer;
            background-color: #000;
            border: 1px solid #000;
        }

        .container form button:hover {
            background-color: #4c4c4c;
            border: 1px solid #4c4c4c;
        }        
        </style>
    <title>Document</title>
</head>
<body>
    <main>
        <div class="container">
            <h2>Publier un produit</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <div>
                    <fieldset>
                        <label for="nom_produit">Nom du produit</label>
                        <input type="text" name="nom_produit" id="">
                        <label for="image">Image</label>
                        <input type="file" name="image" id="">
                        <label for="prix">Prix</label>
                        <input type="number" name="prix" id="">
                        <label for="">Catégories</label>
                        <select name="categorie" id="">
                            <option value="aucun">Aucun</option>
                            <option value="t-shirt">T-shirt</option>
                            <option value="pantalon">Pantalons</option>
                            <option value="chaussures">Chaussures</option>
                            <option value="sacs">Sacs</option>
                            <option value="montres">Montres</option>
                        </select>
                    </fieldset>
                    <fieldset>
                        <label for="taille">Taille</label>
                        <input type="text" name="taille" id="">
                        <label for="couleur">Couleur</label>
                        <input type="text" name="couleur" id="">
                        <label for="origine">Origine</label>
                        <input type="text" name="origine" id="">
                            <label for="description_produit">Description</label>
                            <textarea name="description_produit" id=""></textarea>
                    </fieldset>
                    <button type="submit" name="submit">Publier ce produit</button>
                    <?php if(!empty($erreur)): ?>
                        <p style="color: red; font-weight: bold; text-align: center; position: relative; top: 20px;"><?= $erreur ?></p>
                    <?php elseif(!empty($success)): ?>
                        <p style="color: green; font-weight: bold; text-align: center; position: relative; top: 20px;"><?= $success ?></p>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </main>
</body>
</html>

<style>
    @media screen and (max-width: 1115px) {
        .container {
            position: relative;
            right: 12%;
        }

        .container .desc {
            position: absolute;
            top: 260px;
            right: 25.5em;
        }
    }
</style>