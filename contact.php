<?php
require_once __DIR__.'/header.php';
?>

<!DOCTYPE html>
<html lang="en">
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
            padding-top: 70px;
            font-size: 3em;
            text-align: center;
            padding-bottom: 10px;
        }

        main {
            padding: 80px;
            display: flex;
            flex-direction: column;
        }

        .container-contact {
            padding-top: 20px;
            height: 340px;
            width: 400px;
            display: flex;
            margin: auto;
            flex-direction: column;
            gap: 30px;
            /* border: 1px solid #ccc; */
        }

        .container-contact input {
            padding-top: 10px;
            padding: 3px;
            height: 26px;
            width: 395px;
            /* border-radius: 7px; */
            border: 1px solid #ccc;
        }
        
        .container-contact label {
            font-size: 1.2em;
            font-weight: bold;
            /* border: 1px solid #000; */
        }
        
        .container-contact textarea {
            padding: 3px;
            height: 90px;
            width: 395px;
            /* border-radius: 7px; */
            border: 1px solid #ccc;
        }
        
        .container-contact button {
            font-weight: bold;
            height: 35px;
            width: 405px;
            color: #fff;
            background-color: #000;
            border: 1px solid #000;
            border-radius: 7px;
            transition: 0.5s;
            cursor: pointer;
        }

        .container-contact button:hover {
            background-color: #2E2E2E;
            border: 1px solid #2E2E2E;
        }
    </style>
    <title>Document</title>
</head>
<body>
    <main>
        <h1 data-aos="fade-rigth">Nous contacter</h1>
        <form action="" method="POST" class="container-contact" data-aos="fade-left">
            <div>
                <label for="email">Email</label>
                <input type="email" name="email">
            </div>
            <div>
                <label for="question">Que voulez vous</label>
                <textarea name="question" id="question"></textarea>
            </div>
            <button type="submit" name="submit">Envoyer</button>
        </form>
    </main>
    <!-- CDN JS AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>
</html>

<?php require_once __DIR__.'/footer.php' ?>

<style>
    @media screen and (max-width: 1000px) {
        header {
            position: absolute;
        }

    }

    @media screen and (max-width: 490px) {  

        .container-contact {
            width: 240px;
            /* border: 1px solid #000; */
        }

        .container-contact div input {
            width: 250px;
            /* border: 1px solid #000; */
        }

        .container-contact div textarea {
            width: 250px;
            /* border: 1px solid #000; */
        }

        .container-contact button {
            width: 250px;
            /* border: 1px solid #000; */
        }
    }
</style>