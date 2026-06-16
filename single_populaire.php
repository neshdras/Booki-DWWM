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
        require_once './composant/header.php';
        require '/composant/test.php';
        $name = $_GET["id"] ;
        $hotel = [];
        if ($name) {
            foreach ($favTableau as $key) {
                if ($key["name"] === $name) {
                    $hotel = $key;
                }
            }
        }
        
        if (count($hotel)===0) {
            header('Location: index.php');
        }
    ?>
    <main>
       <section id="detailvignettes">
        <img src="img/<?= $hotel["img"] ?>.jpg" alt=<?= $hotel["name"] ?>>
        <article>
            <h1><?= $hotel["name"] ?></h1>
            <p class="prixhebergement">le prix est <?= $hotel["price"] ?>€</p>
            <p class="rating">
                <?php if(isset($hotel["rate"])){ 
                                             for($i =1; $i <=5; $i++){
                                                 if($i <= $hotel["rate"]){
                                                    echo '<i class="fa-solid fa-star"></i>'; 
                                                    } else{ 
                                                        echo '<i class="fa-solid fa-star empty"></i>'; 
                                                    }
                                                }
                                            } ?>
            </p>
        </article>
       </section>
    </main>

    <?php require_once './composant/footer.php'?>




</body>
</html>