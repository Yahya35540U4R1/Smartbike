<?php
$velos = [
    'bike1' => [
        'nom' => 'Smartbike Urban',
        'prix' => '1 290 €',
        'description' => 'Un vélo électrique léger pour la ville.',
        'image' => 'assets/bike1.jpg',
        'caracteristiques' => [
            'Autonomie' => '60 km',
            'Batterie' => '36V - 10Ah',
            'Poids' => '19 kg'
        ]
    ],
    'bike5' => [
        'nom' => 'Smartbike Sport',
        'prix' => '1 890 €',
        'description' => 'Un vélo électrique confortable pour les longs trajets.',
        'image' => 'assets/bike5.jpg',
        'caracteristiques' => [
            'Autonomie' => '95 km',
            'Batterie' => '48V - 14Ah',
            'Poids' => '22 kg'
        ]
    ]
];

$modele = $_GET['modele'] ?? '';
$veloSelectionne = ($modele !== '' && isset($velos[$modele])) ? $velos[$modele] : null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Smartbike - Détails produit</title>
</head>
<body>
    <h1>Fiche produit Smartbike</h1>

    <?php if ($veloSelectionne === null): ?>
        <p>Modèle introuvable ou aucun modèle sélectionné.</p>
        <p><a href="index.php">Retour à l'accueil</a></p>
    <?php else: ?>
        <h2><?php echo htmlspecialchars($veloSelectionne['nom']); ?></h2>
        <p><strong>Prix :</strong> <?php echo htmlspecialchars($veloSelectionne['prix']); ?></p>
        <p><?php echo htmlspecialchars($veloSelectionne['description']); ?></p>
        <img src="<?php echo htmlspecialchars($veloSelectionne['image']); ?>" alt="<?php echo htmlspecialchars($veloSelectionne['nom']); ?>" width="300">

        <h3>Caractéristiques techniques</h3>
        <table border="1">
            <?php foreach ($veloSelectionne['caracteristiques'] as $critere => $valeur): ?>
                <tr>
                    <th><?php echo htmlspecialchars($critere); ?></th>
                    <td><?php echo htmlspecialchars($valeur); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h3>Modèles similaires</h3>
        <ul>
            <?php foreach ($velos as $cle => $autre): ?>
                <?php if ($cle !== $modele): ?>
                    <li><a href="produit.php?modele=<?php echo htmlspecialchars($cle); ?>"><?php echo htmlspecialchars($autre['nom']); ?></a></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>

        <p><a href="index.php">Retour à l'accueil</a></p>
    <?php endif; ?>
</body>
</html>