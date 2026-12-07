<?php
require_once 'include/data.php';

if (isset($_GET['modele']) && isset($velo[$_GET['modele']])) {
    $produit = $velo[$_GET['modele']];
} else {
    $produit = null;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produit</title>
</head>
<body>

<?php if ($produit != null) { ?>
    <h1><?php echo $produit['nom']; ?></h1>
    <p>Prix : <?php echo $produit['prix']; ?></p>
    <p><?php echo $produit['description']; ?></p>
    <img src="<?php echo htmlspecialchars($produit['image']); ?>" alt="<?php echo htmlspecialchars($produit['nom']); ?>" style="max-width: 350px; height: auto;">
    <ul>
        <li>Batterie : <?php echo htmlspecialchars($produit['caracteristiques']['batterie']); ?></li>
        <li>Temps de charge : <?php echo htmlspecialchars($produit['caracteristiques']['temps_charge']); ?></li>
    </ul>
<?php } else { ?>
    <p>Vélo introuvable.</p>
<?php } ?>

</body>
</html>