<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booki</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://kit.fontawesome.com/2bb90c57b5.js" crossorigin="anonymous"></script>

</head>
<body>
    <?php 
        require_once "./composant/header.php";
        require "/composant/test.php";

    ?>

    <main>
        <section id="findhebergement">
            <h1>Trouvez votre hébergement pour des vacances de rêve</h1>
            <p>En plein centre ville ou en pleine nature</p>

            <form action="POST">
                <i class="fa-solid fa-location-dot"></i>
                <input id="searchCity" type="text" placeholder="Marseille, France">
                <input id="search" type="submit" value="Rechercher">
                <button id="displayOnMobile"><i class="fa-sharp fa-solid fa-magnifying-glass"></i></button>
            </form>

            <div>
                <h3>Filtres</h3>
                <ul id="filters">
                    <li><a href="#"><i class="fa-solid fa-money-bill-1-wave"></i> Économique</a></li>
                    <li><a href="#"><i class="fa-solid fa-person"></i> Familial</a></li>
                    <li><a href="#"><i class="fa-solid fa-heart"></i> Romantique</a></li>
                    <li><a href="#"><i class="fa-solid fa-dog"></i> Animaux autorisés</a></li>
                </ul>
            </div>
            

            <p id="findHebergement"><i class="fa-solid fa-info"></i> Plus de 500 logements sont disponibles dans cette ville</p>
        </section>

        <section id="hebergementAndPopulaire">
            <div id="hebergements">
                <h2>Hébergement à Marseille</h2>

                <div>
                    <?php
                        foreach ($allHotel as $key) :
                    ?>
                    <article>
                        <a href="single_hebergement.php?id=<?= $key["name"] ?>">
                            <img src="img/<?=$key["img"]?>.jpg" alt="<?= $key["name"] ?>">

                            <div class="infozone">
                                <h3><?= $key["name"] ?></h3>
                                <p>Nuit à partir de <?= $key["price"] ?>€</p>
                                <div class="rating">
                                    <?php if(isset($key["rate"])){ 
                                             for($i =1; $i <=5; $i++){
                                                 if($i <= $key["rate"]){
                                                    echo '<i class="fa-solid fa-star"></i>'; 
                                                    } else{ 
                                                        echo '<i class="fa-solid fa-star empty"></i>'; 
                                                    }
                                                }
                                            } ?>
                                </div>
                            </div>
                        </a>
                    </article>
                    <?php endforeach ?>
                </div>
                <a href="#">Afficher plus</a>
            </div>

            <aside>
                <div>
                    <h2>Les plus populaires</h2>
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <div id="aside_card">

                    <?php
                        foreach ($favTableau as $key) :
                    ?>
                    <article>
                        <a href="single_populaire.php?id=<?= $key["name"] ?>">
                            <img src="img/<?=$key["img"]?>.jpg" alt="<?= $key["name"] ?>">

                            <div class="infozone">
                                <h3><?= $key["name"] ?></h3>
                                <p>Nuit à partir de <?= $key["price"] ?>€</p>
                                <div class="rating">
                                    <?php if(isset($key["rate"])){ 
                                             for($i =1; $i <=5; $i++){
                                                 if($i <= $key["rate"]){
                                                    echo '<i class="fa-solid fa-star"></i>'; 
                                                    } else{ 
                                                        echo '<i class="fa-solid fa-star empty"></i>'; 
                                                    }
                                                }
                                            } ?>
                                </div>
                            </div>
                        </a>
                    </article>
                    <?php endforeach ?>
                </div>

            </aside>
        </section>

        <section id="activites">
            <h2>Activités à Marseille</h2>
            <div>
                <?php foreach ($activiteTableau as $key): ?>           
                <a href="single_activite.php?id=<?= $key["name"] ?>">
                    <figure>
                        <img src="img/<?= $key["img"] ?>.jpg" alt="<?= $key["name"] ?>">
                        <figcaption>
                            <?= $key["name"] ?>
                        </figcaption>
                    </figure>
                </a>
                <?php endforeach?>
            </div>
        </section>
    </main>

    <?php require_once "./composant/footer.php" ?>
</body>
</html>