<?php
$velos = [
    'bike1' => [
        'nom' => 'Smartbike Urban',
        'prix' => '1 290 EUR',
        'description' => 'Un vélo électrique léger pour la ville.',
        'image' => 'assets/img/velo.jpg',
        'caracteristiques' => [
            'Autonomie' => '60 km',
            'Batterie' => '36V - 10Ah',
            'Poids' => '19 kg'
        ]
    ],
    'bikeone' => [
        'nom' => 'BikeOne',
        'prix' => '1 490 EUR',
        'description' => 'Un vélo électrique polyvalent pour vos trajets quotidiens.',
        'image' => 'assets/img/velo.jpg',
        'caracteristiques' => [
            'Autonomie' => '70 km',
            'Batterie' => '36V - 12Ah',
            'Poids' => '20 kg'
        ]
    ],
    'bike22' => [
        'nom' => 'Bike22',
        'prix' => '1 690 EUR',
        'description' => 'Un vélo électrique compact et performant.',
        'image' => 'assets/img/velo2.jpg',
        'caracteristiques' => [
            'Autonomie' => '80 km',
            'Batterie' => '48V - 12Ah',
            'Poids' => '21 kg'
        ]
    ],
    'bikefirst' => [
        'nom' => 'BikeFirst',
        'prix' => '1 790 EUR',
        'description' => 'Un vélo électrique conçu pour les premiers grands voyages.',
        'image' => 'assets/img/velo2.jpg',
        'caracteristiques' => [
            'Autonomie' => '90 km',
            'Batterie' => '48V - 13Ah',
            'Poids' => '22 kg'
        ]
    ],
    'bike5' => [
        'nom' => 'Bike5',
        'prix' => '1 890 EUR',
        'description' => 'Un vélo électrique confortable pour les longs trajets.',
        'image' => 'assets/img/velo2.jpg',
        'caracteristiques' => [
            'Autonomie' => '95 km',
            'Batterie' => '48V - 14Ah',
            'Poids' => '22 kg'
        ]
    ]
];

$modele = isset($_GET['modele']) && is_string($_GET['modele'])
    ? trim($_GET['modele'])
    : '';
$veloSelectionne = ($modele !== '' && isset($velos[$modele])) ? $velos[$modele] : null;

function echapper(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $veloSelectionne !== null ? echapper($veloSelectionne['nom']) . ' - ' : ''; ?>Smartbike</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <h1>Fiche produit Smartbike</h1>

    <?php if ($veloSelectionne === null): ?>
        <p>Modèle introuvable ou aucun modèle sélectionné.</p>
        <p><a href="index.php">Retour à l'accueil</a></p>
    <?php else: ?>
        <h2><?php echo echapper($veloSelectionne['nom']); ?></h2>
        <p><strong>Prix :</strong> <?php echo echapper($veloSelectionne['prix']); ?></p>
        <p><?php echo echapper($veloSelectionne['description']); ?></p>
        <img src="<?php echo echapper($veloSelectionne['image']); ?>" alt="<?php echo echapper($veloSelectionne['nom']); ?>" width="300">

        <h3>Caractéristiques techniques</h3>
        <table border="1">
            <?php foreach ($veloSelectionne['caracteristiques'] as $critere => $valeur): ?>
                <tr>
                    <th><?php echo echapper($critere); ?></th>
                    <td><?php echo echapper($valeur); ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h3>Modèles similaires</h3>
        <ul>
            <?php foreach ($velos as $cle => $autre): ?>
                <?php if ($cle !== $modele): ?>
                    <li><a href="produit.php?modele=<?php echo rawurlencode($cle); ?>"><?php echo echapper($autre['nom']); ?></a></li>
                <?php endif; ?>
            <?php endforeach; ?>
        </ul>

        <p><a href="index.php">Retour à l'accueil</a></p>
        <p><a href="contact.php">Contactez-nous</a></p>
        <p><a href="about.php">À propos de Smartbike</a></p>
    <?php endif; ?>
</body>
</html>