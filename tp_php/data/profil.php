
<?php
session_start();

// Vérifier si le login existe
if (!isset($_SESSION["login"])) {

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon profil</title>
</head>
<body>

    <h1>Bienvenue !</h1>

    <p>
        Bonjour
        <?php echo htmlspecialchars($_SESSION["login"]); ?>
    </p>

    <p>Vous êtes connecté.</p>

    <hr>

    <h2>Informations du Cookie JSON</h2>

    <?php

    if (isset($_COOKIE["informations"])) {

        // Transformer JSON en tableau PHP
        $donnees = json_decode(
            $_COOKIE["informations"],
            true
        );

        if (is_array($donnees)) {

            echo "Login : " .
                htmlspecialchars($donnees["login"] ?? "");

            echo "<br>";

            echo "Date de connexion : " .
                htmlspecialchars($donnees["date_connexion"] ?? "");

        } else {

            echo "Cookie JSON invalide.";

        }

    } else {

        echo "Aucune information trouvée.";

    }

    ?>

    <hr>

    <a href="deconnexion.php">Se déconnecter</a>

</body>
</html>
