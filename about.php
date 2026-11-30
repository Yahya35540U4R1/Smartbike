<?php
// Titre et description propres à la page À propos
$pageTitle = 'À propos de Smartbike — Mobilité électrique urbaine';
$pageDescription = 'Découvrez l’histoire, la mission, les valeurs et l’atelier de Smartbike, créateur du vélo électrique Bike5.';
$currentPage = 'about';

require_once __DIR__ . '/includes/header.php';
?>

<main id="contenu-principal" class="about-page">
    <section class="about-hero">
        <h1>À propos de Smartbike</h1>
        <p>
            Repenser les déplacements du quotidien avec des vélos électriques fiables,
            accessibles et conçus pour la ville, à commencer par notre nouveau modèle <strong>Bike5</strong>.
        </p>
    </section>

    <section class="about-histoire">
        <h2>Notre histoire et notre mission</h2>
        <p>
            Fondée pour répondre aux nouveaux enjeux de mobilité urbaine, Smartbike accompagne
            les cyclistes au quotidien avec une gamme pensée pour tous les trajets :
            <strong>Bike5</strong>, <strong>BikeOne</strong>, <strong>Bike22</strong> et <strong>BikeFirst</strong>.
        </p>
        <p>
            Notre mission est d'offrir une alternative pratique, durable et agréable aux déplacements
            motorisés polluants, sans compromis sur le confort ni la sécurité.
</p>
    </section>

    <section class="about-valeurs">
        <h2>Nos valeurs</h2>
        <ul>
            <li><strong>Fiabilité :</strong> des vélos testés et pensés pour un usage régulier.</li>
            <li><strong>Accessibilité :</strong> une prise en main simple et une ergonomie adaptée à chacun.</li>
            <li><strong>Durabilité :</strong> une approche responsable de la mobilité et des matériaux.</li>
        </ul>
    </section>

    <section class="about-atelier">
        <h2>Notre équipe et notre atelier</h2>
        <figure>
            <img
                src="assets/img/atelier-smartbike.webp"
                alt="Équipe Smartbike travaillant sur l'assemblage et le contrôle qualité des vélos électriques dans l'atelier"
                loading="lazy"
            >
            <figcaption>L'atelier et l'équipe Smartbike mobilisés autour du lancement du Bike5.</figcaption>
        </figure>
    </section>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
