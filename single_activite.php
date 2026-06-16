<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booki</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/vingettes.css">
    <script src="https://kit.fontawesome.com/2bb90c57b5.js" crossorigin="anonymous"></script>

</head>
<body>
    <?php 
        require_once "./composant/header.php";
        require "/composant/test.php";
        $name = $_GET["id"] ;
        $activite = [];
        if ($name) {
            foreach ($activiteTableau as $key) {
                if ($key["name"] === $name) {
                    $activite = $key;
                }
            }
        }
        
        if (count($activite)===0) {
            header('Location: index.php');
        }
    ?>
    
    <main>
       <section id="detailvignettes">
        <img src="img/<?=$activite["img"]?>.jpg" alt=<?= $activite["name"] ?>>
        <article>
            <h1><?= $activite["name"] ?></h1>
        </article>
       </section>
    </main>

<?php require_once "./composant/footer.php" ?>

</body>
</html>