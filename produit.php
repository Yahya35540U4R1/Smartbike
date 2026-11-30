<?php
$modele = $_GET['modele'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Smartbike - Details produit</title>
</head>
<body>
    <h1>Fiche produit Smartbike</h1>

    <?php if ($modele === ''): ?>
        <p>Modele introuvable : aucun modele selectionne.</p>
    <?php else: ?>
        <p>Modele demande : <?php echo htmlspecialchars($modele); ?></p>
       <?php endif; ?>

        <p><a href="index.php">Retour a l' accueil</a></p>
    </body>
    </html>
