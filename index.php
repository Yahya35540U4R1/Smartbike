<?php
$velos = [
    [
        "nom" => "Bike5",
        "modele" => "bike5",
        "description" => "Découvrez le Bike5 de Smartbike."
    ],
    [
        "nom" => "BikeOne",
        "modele" => "bikeone",
        "description" => "Découvrez le BikeOne de Smartbike."
    ],
    [
        "nom" => "Bike22",
        "modele" => "bike22",
        "description" => "Découvrez le Bike22 de Smartbike."
    ],
    [
        "nom" => "BikeFirst",
        "modele" => "bikefirst",
        "description" => "Découvrez le BikeFirst de Smartbike."
    ]
];
?>

<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Smartbike - Nos vélos électriques</title>
        <meta name="description" content="Découvrez Smartbike et nos vélos électriques innovants.">
        <link rel="stylesheet" href="assets/css/style.css">
    </head>

    <body>

        <header>
            <h1>Smartbike</h1>
            <nav>
                <a href="index.php">Accueil</a>
                <a href="about.php">À propos</a>
                <a href="contact.php">Contact</a>
            </nav>
        </header>

        <main>
            <section class="accueil">
                <div class="accueil-texte">
                    <h2>Roulez vers le futur avec Smartbike</h2>

                    <p>
                        Découvrez une nouvelle façon de vous déplacer
                        grâce à nos vélos électriques modernes,
                        confortables et performants.
                    </p>

                    <a href="#velos">Découvrir nos vélos</a>
                </div>

                <div class="accueil-image">
                    <img src="assets/img/velo.jpg" alt="Vélo électrique Smartbike">
                </div>
            </section>

            <section class="avantages">
                <h2>Pourquoi choisir Smartbike ?</h2>

                <div class="avantages-container">

                    <article>
                        <h3>Mobilité écologique</h3>
                        <p>Déplacez-vous tout en réduisant votre impact sur l'environnement.</p>
                    </article>

                    <article>
                        <h3>Confort au quotidien</h3>
                        <p>Profitez d'une expérience de conduite agréable et pratique.</p>
                    </article>

                    <article>
                        <h3>Technologie innovante</h3>
                        <p>Découvrez des vélos électriques conçus pour répondre à vos besoins.</p>
                    </article>

                </div>
            </section>

            <section id="velos">
                <h2>Nos vélos électriques</h2>


                <div class="velos-container">

                    <?php foreach ($velos as $velo): ?>
                        <article class="velo">
                            <h3><?php echo htmlspecialchars($velo['nom'], ENT_QUOTES, 'UTF-8'); ?></h3>
                            <p><?php echo htmlspecialchars($velo['description'], ENT_QUOTES, 'UTF-8'); ?></p>
                            <a href="produit.php?modele=<?php echo rawurlencode($velo['modele']); ?>">
                                Découvrir
                            </a>
                        </article>
                    <?php endforeach; ?>

                </div>

            </section>

            <section class="appel-action">
                <h2>Prêt à découvrir une nouvelle façon de rouler ?</h2>
                <p>Choisissez le vélo électrique qui correspond à vos besoins.</p>
                <a href="#velos">Voir nos modèles</a>
            </section>
        </main>

        <footer>
            <p>&copy; 2026 Smartbike - Tous droits réservés.</p>
        </footer>

    </body>
</html>
