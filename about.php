<?php
// Informations utilisées dans la balise <head> de la page.
$pageTitle = 'À propos de Smartbike — Mobilité électrique urbaine';
$pageDescription = 'Découvrez l’histoire, la mission, les valeurs et l’atelier de Smartbike.';
$currentPage = 'about';

// Charge l’en-tête commun à toutes les pages du site.
// require_once évite de charger ce fichier plusieurs fois.
require_once __DIR__ . '/include/header.php';
?>
<!DOCTYPE html>
<html lang="fr">
<main id="contenu-principal" class="about-page">

 
<head>
    <meta charset="UTF-8">
    <title>Produit</title>
</head>
<body>


    <!-- Présentation rapide de l’entreprise -->
    <section class="about-hero" aria-labelledby="titre-about">
        <h1 id="titre-about">À propos de Smartbike</h1>
        <p>
            Repenser les déplacements du quotidien avec des vélos électriques fiables,
            accessibles et conçus pour la ville, à commencer par notre nouveau modèle
            <strong>Bike5</strong>.
        </p>
    </section>

    <!-- Histoire et objectif de Smartbike -->
    <section class="about-histoire" aria-labelledby="titre-histoire">
        <h2 id="titre-histoire">Notre histoire et notre mission</h2>

        <p>
            Fondée pour répondre aux nouveaux enjeux de mobilité urbaine,
            Smartbike accompagne les cyclistes au quotidien avec une gamme
            pensée pour tous les trajets : <strong>Bike5</strong>,
            <strong>BikeOne</strong>, <strong>Bike22</strong> et
            <strong>BikeFirst</strong>.
        </p>

        <p>
            Notre mission est d’offrir une alternative pratique, durable et
            agréable aux déplacements motorisés polluants, sans compromis
            sur le confort ni la sécurité.
        </p>
    </section>

    <!-- Principes de l’entreprise -->
    <section class="about-valeurs" aria-labelledby="titre-valeurs">
        <h2 id="titre-valeurs">Nos valeurs</h2>

        <ul>
            <li>
                <strong>Fiabilité :</strong>
                des vélos testés et pensés pour un usage régulier.
            </li>
            <li>
                <strong>Accessibilité :</strong>
                une prise en main simple et une ergonomie adaptée à chacun.
            </li>
            <li>
                <strong>Durabilité :</strong>
                une approche responsable de la mobilité et des matériaux.
            </li>
        </ul>
    </section>

    <!-- Présentation de l’équipe et de l’atelier -->
    <section class="about-atelier" aria-labelledby="titre-atelier">
        <h2 id="titre-atelier">Notre équipe et notre atelier</h2>

        <figure>
            <img
                src="assets/img/atelier-smartbike.webp"
                alt="Équipe Smartbike travaillant sur l’assemblage et le contrôle qualité des vélos électriques dans l’atelier"
                loading="lazy"
                width="1200"
                height="800"
            >

            <figcaption>
                L’atelier et l’équipe Smartbike mobilisés autour du lancement du Bike5.
            </figcaption>
        </figure>
    </section>

</main>

</body>
</html>

<?php
// Charge le pied de page commun à toutes les pages.
require_once __DIR__ . '/include/footer.php';
?>
