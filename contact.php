<?php

// Page de contact Smartbike

$erreurs = [];
$succes = "";

// Initialiser les champs du formulaire
$nom = "";
$email = "";
$sujet = "";
$message = "";

// Vérifier si le formulaire a été envoyé
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Récupérer les informations du formulaire
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $sujet = trim($_POST["sujet"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Vérifier le nom
    if (empty($nom)) {
        $erreurs[] = "Le nom est obligatoire.";
    } elseif (strlen($nom) < 2) {
        $erreurs[] = "Le nom doit contenir au moins 2 caractères.";
    }

    // Vérifier l'adresse e-mail
    if (empty($email)) {
        $erreurs[] = "L'adresse e-mail est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    // Vérifier le sujet
    if (empty($sujet)) {
        $erreurs[] = "Veuillez choisir un sujet.";
    } elseif (!in_array($sujet, ["information", "SAV", "partenariat"], true)) {
        $erreurs[] = "Le sujet sélectionné est invalide.";
    }

    // Vérifier le message
    if (empty($message)) {
        $erreurs[] = "Le message est obligatoire.";
    } elseif (strlen($message) < 10) {
        $erreurs[] = "Le message doit contenir au moins 10 caractères.";
    }

    // Enregistrer le message si aucune erreur
    if (empty($erreurs)) {

        // Chemin du fichier CSV
        $fichier = __DIR__ . "/data/message.csv";

        // Ouvrir le fichier en mode ajout
        $ouverture = fopen($fichier, "a");

        if ($ouverture !== false) {

            // Ajouter les titres si le fichier est vide
            if (filesize($fichier) == 0) {

                fputcsv($ouverture, [
                    "Nom",
                    "Email",
                    "Sujet",
                    "Message",
                    "Date"
                ], ";");

            }

            // Préparer les informations du visiteur
            $donnees = [
                $nom,
                $email,
                $sujet,
                $message,
                date("Y-m-d H:i:s")
            ];

            // Enregistrer les informations
            if (fputcsv($ouverture, $donnees, ";") !== false) {

                $succes = "Votre message a été envoyé avec succès !";

                // Vider les champs après l'enregistrement
                $nom = "";
                $email = "";
                $sujet = "";
                $message = "";

            } else {

                $erreurs[] = "Impossible d'enregistrer votre message.";

            }

            // Fermer le fichier
            fclose($ouverture);

        } else {

            $erreurs[] = "Impossible d'ouvrir le fichier CSV.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Contact - Smartbike</title>

    <meta name="description" content="Contactez l'équipe Smartbike.">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <h1>Contactez-nous</h1>

    <main>

        <section class="contact-section">

            <h2>Envoyez-nous un message</h2>

            <!-- Afficher le message de succès -->
            <?php if (!empty($succes)) : ?>

                <div class="succes">
                    <p><?php echo htmlspecialchars($succes); ?></p>
                </div>

            <?php endif; ?>

            <!-- Afficher les erreurs -->
            <?php if (!empty($erreurs)) : ?>

                <div class="erreurs">

                    <?php foreach ($erreurs as $erreur) : ?>

                        <p>
                            <?php echo htmlspecialchars($erreur); ?>
                        </p>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <!-- Formulaire de contact -->
            <form action="contact.php" method="POST">

                <!-- Champ Nom -->
                <div>
                    <label for="nom">Nom :</label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Votre nom"
                        value="<?php echo htmlspecialchars($nom); ?>"
                        required
                        minlength="2"
                    >
                </div>

                <!-- Champ E-mail -->
                <div>
                    <label for="email">E-mail :</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Votre adresse e-mail"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                    >
                </div>

                <!-- Champ Sujet -->
                <div>
                    <label for="sujet">Sujet :</label>

                    <select id="sujet" name="sujet" required>

                        <option value="">Choisissez un sujet</option>

                        <option value="information"
                            <?php if ($sujet == "information") echo "selected"; ?>>
                            Information
                        </option>

                        <option value="SAV"
                            <?php if ($sujet == "SAV") echo "selected"; ?>>
                            SAV
                        </option>

                        <option value="partenariat"
                            <?php if ($sujet == "partenariat") echo "selected"; ?>>
                            Partenariat
                        </option>

                    </select>
                </div>

                <!-- Champ Message -->
                <div>
                    <label for="message">Message :</label>

                    <textarea
                        id="message"
                        name="message"
                        placeholder="Écrivez votre message..."
                        required
                        minlength="10"
                    ><?php echo htmlspecialchars($message); ?></textarea>

                    <small>10 caractères minimum</small>
                </div>

                <!-- Bouton Envoyer -->
                <button type="submit">
                    Envoyer le message →
                </button>

            </form>

        </section>

    </main>

</body>
</html>
