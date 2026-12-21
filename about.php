<?php
// Variables utilisées par header.php (ou par le <title> de la page) pour personnaliser l'onglet et le SEO.
$pageTitle = 'À propos de Smartbike - Mobilité électrique urbaine';
$pageDescription = "Découvrez l'histoire, la mission, les valeurs et l'atelier de Smartbike.";
$currentPage = 'about'; // Sert souvent à mettre la classe "active" sur le lien "À propos" dans le menu.

// DIR représente le dossier actuel du fichier about.php ; require_once charge header.php une seule fois.
// Si header.php plante, PHP s'arrête (contrairement à include qui continue).
require_once DIR . '/include/header.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <!-- Encodage UTF-8 pour afficher correctement les accents (é, è, à, ç...). -->
    <meta charset="UTF-8">
    <!-- Adapte l'affichage à la largeur de l'écran (mobile, tablette, PC). -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- htmlspecialchars() protège contre les failles XSS si $pageTitle contient des caractères spéciaux. -->
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <!-- Charge la feuille de style dédiée à cette page (à vérifier si header.php charge déjà le CSS). -->
    <link rel="stylesheet" href="assets/css/about.css">
</head>
<body>
    <!-- Conteneur principal unique de la page (bon réflexe accessibilité + ciblage CSS). -->
   <style>
    <main id="contenu-principal" class="about-page">
<!-- Bloc d'introduction (hero) avec un seul <h1> pour la hiérarchie SEO/accessibilité. -->
        <section class="about-hero" aria-labelledby="titre-about">
            <span class="badge">Mobilité urbaine</span>
            <h1 id="titre-about">À propos de Smartbike</h1>
            <p>
                Repenser les déplacements du quotidien avec des vélos électriques fiables,
                accessibles et conçus pour la ville, à commencer par notre nouveau modèle
                <strong>Bike5</strong>.
            </p>
        </section>

        <!-- Carte dédiée à l'historique et à la mission de la marque. -->
        <section class="about-card about-histoire" aria-labelledby="titre-histoire">
            <h2 id="titre-histoire">Notre histoire et notre mission</h2>
            <p>
                Fondée pour répondre aux nouveaux enjeux de mobilité urbaine, Smartbike accompagne
                les cyclistes au quotidien avec une gamme pensée pour tous les trajets :
                <strong>Bike5</strong>, <strong>Bike22</strong> et <strong>BikeFirst</strong>.
            </p>
            <p>
                Notre mission est d'offrir une alternative pratique, durable et agréable aux
                déplacements motorisés polluants, sans compromis sur le confort ni la sécurité.
            </p>
        </section>
<!-- Liste structurée des valeurs sous forme de grille (gérée en CSS). -->
        <section class="about-card about-valeurs" aria-labelledby="titre-valeurs">
            <h2 id="titre-valeurs">Nos valeurs</h2>
            <ul class="valeurs-grid">
                <li>
                    <strong>Fiabilité</strong>
                    <span>Des vélos testés et pensés pour un usage régulier.</span>
                </li>
                <li>
                    <strong>Accessibilité</strong>
                    <span>Une prise en main simple et une ergonomie adaptée à chacun.</span>
                </li>
                <li>
                    <strong>Durabilité</strong>
                    <span>Une approche responsable de la mobilité et des matériaux.</span>
                </li>
            </ul>
        </section>

        <!-- Section photo : <figure> relie l'image à sa légende <figcaption>. -->
        <section class="about-card about-atelier" aria-labelledby="titre-atelier">
            <h2 id="titre-atelier">Notre équipe et notre atelier</h2>
            <figure class="atelier-figure">
                <!-- src = chemin relatif vers l'image ; alt = texte alternatif si l'image ne charge pas ; loading="lazy" diffère le chargement. -->
                <img
                    src="Pony réimplante la fabrication de ses vélos électriques sur le ...
https://www.bing.com/images/search?q=&view=detailv2&id=3A58F8829C2554A8AADCAF8F69B9A677DFEB9099&ccid=wiambY5L&iss=fav&FORM=SVIM01&idpview=singleimage&mediaurl=https%253a%252f%252fwww.todiffusion.com%252fwp-content%252fuploads%252f2025%252f10%252fPony-reimplante-la-fabrication-de-ses-velos-electriques-sur-le-territoire-francais.jpg&expw=1344&exph=768&thid=OIP.wiambY5L7GunxIAeYr27HwHaEO
www.todiffusion.com
"
                    alt="Équipe travaillant sur l'assemblage et le contrôle qualité des vélos électriques dans l'atelier"
                    loading="lazy"
                >
                <figcaption>
                    L'atelier et l'équipe Smartbike mobilisés autour du lancement du Bike5.
                </figcaption>
            </figure>
        </section>

    </main>
       </style>

    <!-- Inclut le pied de page commun à toutes les pages du site. -->
    <?php require_once DIR . '/include/footer.php'; ?>
</body>
</html>
