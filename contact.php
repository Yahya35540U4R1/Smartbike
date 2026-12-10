<?php

$pageTitre = "Contact - Smartbike";

$erreurs = [];
$succes = "";

$nom = "";
$email = "";
$sujet = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $sujet = trim($_POST["sujet"] ?? "");
    $message = trim($_POST["message"] ?? "");

    // Vérification du nom
    if (empty($nom)) {
        $erreurs[] = "Veuillez saisir votre nom.";
    } elseif (strlen($nom) < 2) {
        $erreurs[] = "Le nom doit contenir au moins 2 caractères.";
    }

    // Vérification de l'adresse e-mail
    if (empty($email)) {
        $erreurs[] = "Veuillez saisir votre adresse e-mail.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Veuillez saisir une adresse e-mail valide.";
    }

    // Vérification du sujet
    $sujetsAutorises = ["information", "SAV", "partenariat"];

    if (!in_array($sujet, $sujetsAutorises, true)) {
        $erreurs[] = "Veuillez sélectionner un sujet valide.";
    }

    // Vérification du message
    if (empty($message)) {
        $erreurs[] = "Veuillez saisir votre message.";
    } elseif (strlen($message) < 10) {
        $erreurs[] = "Votre message doit contenir au moins 10 caractères.";
    }

    // Enregistrement dans le fichier CSV
    if (empty($erreurs)) {

        $fichier = __DIR__ . "/data/message.csv";
        $ouverture = fopen($fichier, "a");

        if ($ouverture !== false) {

            if (flock($ouverture, LOCK_EX)) {

                if (fstat($ouverture)["size"] === 0) {
                    fputcsv(
                        $ouverture,
                        ["Nom", "Email", "Sujet", "Message", "Date"],
                        ";"
                    );
                }

                $donnees = [
                    $nom,
                    $email,
                    $sujet,
                    $message,
                    date("Y-m-d H:i:s")
                ];

                if (fputcsv($ouverture, $donnees, ";") !== false) {
                    $succes = "Votre message a été envoyé avec succès !";

                    $nom = "";
                    $email = "";
                    $sujet = "";
                    $message = "";
                } else {
                    $erreurs[] = "Une erreur est survenue pendant l'enregistrement.";
                }

                flock($ouverture, LOCK_UN);

            } else {
                $erreurs[] = "Impossible d'accéder au fichier des messages.";
            }

            fclose($ouverture);

        } else {
            $erreurs[] = "Impossible d'enregistrer votre message. Vérifiez le dossier data.";
        }
    }
}

include "include/header.php";

?>

<section class="contact-section">

    <div class="contact-intro">
        <span class="section-tag">NOUS SOMMES À VOTRE ÉCOUTE</span>

        <h1>Contactez <span>Smartbike</span></h1>

        <p>
            Une question sur nos vélos électriques ?
            Besoin d'aide ou d'informations ?
            Notre équipe est là pour vous répondre.
        </p>
    </div>

    <div class="contact-container">

        <div class="contact-info">

            <h2>Parlons de votre projet !</h2>

            <p>
                Remplissez le formulaire et notre équipe
                prendra le temps de vous répondre.
            </p>

            <div class="info-item">
                <span>✉️</span>
                <div>
                    <h3>E-mail</h3>
                    <p>Contactez-nous via le formulaire.</p>
                </div>
            </div>

            <div class="info-item">
                <span>🚲</span>
                <div>
                    <h3>Nos vélos</h3>
                    <p>Découvrez notre gamme de vélos électriques.</p>
                </div>
            </div>

            <div class="info-item">
                <span>🤝</span>
                <div>
                    <h3>Notre équipe</h3>
                    <p>Nous sommes disponibles pour vous accompagner.</p>
                </div>
            </div>

        </div>

        <div class="contact-form-container">

            <h2>Envoyez-nous un message</h2>
            <p class="form-description">
                Tous les champs marqués sont obligatoires.
            </p>

            <?php if (!empty($erreurs)): ?>
                <div class="message-erreur">
                    <?php foreach ($erreurs as $erreur): ?>
                        <p><?php echo htmlspecialchars($erreur); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($succes)): ?>
                <div class="message-succes">
                    <?php echo htmlspecialchars($succes); ?>
                </div>
            <?php endif; ?>

            <form action="contact.php" method="POST">

                <div class="form-group">
                    <label for="nom">Votre nom *</label>
                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Exemple : Islem"
                        value="<?php echo htmlspecialchars($nom); ?>"
                        minlength="2"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Votre adresse e-mail *</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="exemple@email.com"
                        value="<?php echo htmlspecialchars($email); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="sujet">Sujet *</label>
                    <select id="sujet" name="sujet" required>
                        <option value="">Choisissez un sujet</option>

                        <option value="information"
                            <?php echo ($sujet === "information") ? "selected" : ""; ?>>
                            Demande d'information
                        </option>

                        <option value="SAV"
                            <?php echo ($sujet === "SAV") ? "selected" : ""; ?>>
                            Service après-vente
                        </option>

                        <option value="partenariat"
                            <?php echo ($sujet === "partenariat") ? "selected" : ""; ?>>
                            Partenariat
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="message">Votre message *</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        minlength="10"
                        placeholder="Écrivez votre message ici..."
                        required
                    ><?php echo htmlspecialchars($message); ?></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    Envoyer mon message →
                </button>

            </form>

        </div>

    </div>

</section>

<?php include "include/footer.php"; ?>
