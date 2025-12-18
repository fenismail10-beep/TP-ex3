<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire de contact</title>
</head>
<body>
    <h1>Formulaire de contact</h1>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $message = trim($_POST['message'] ?? '');
        $erreurs = [];
        if (empty($nom)) {
            $erreurs[] = "Le champ nom est requis.";
        }
        if (empty($email)) {
            $erreurs[] = "Le champ email est requis.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "Le format de l'email est invalide.";
        }
        if (empty($message)) {
            $erreurs[] = "Le champ message est requis.";
        }
        if (empty($erreurs)) {
            echo "<h2>Merci pour votre message !</h2>";
            echo "<p><strong>Nom :</strong> " . htmlspecialchars($nom) . "</p>";
            echo "<p><strong>Email :</strong> " . htmlspecialchars($email) . "</p>";
            echo "<p><strong>Message :</strong> " . nl2br(htmlspecialchars($message)) . "</p>";
        } else {
            echo "<h2>Erreurs :</h2>";
            echo "<ul>";
            foreach ($erreurs as $erreur) {
                echo "<li>" . htmlspecialchars($erreur) . "</li>";
            }
            echo "</ul>";
        }
    }
    ?>
    <form method="POST" action="">
        <label for="nom">Nom :</label><br>
        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"><br><br>

        <label for="email">Email :</label><br>
        <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"><br><br>

        <label for="message">Message :</label><br>
        <textarea id="message" name="message" rows="5" cols="30"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea><br><br>

        <button type="submit">Envoyer</button>
    </form>
</body>
</html>