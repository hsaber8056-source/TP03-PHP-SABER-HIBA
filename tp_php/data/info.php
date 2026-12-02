<?php

// ==========================================
// Partie 1 : Récupération des données GET
// ==========================================

$nom = $_GET["nom"] ?? "";
$prenom = $_GET["prenom"] ?? "";
$sexe = $_GET["sexe"] ?? "";

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Informations</title>
</head>

<body>

    <h1>Informations personnelles</h1>

    <?php

    echo "Nom : " . htmlspecialchars($nom) . "<br>";
    echo "Prenom : " . htmlspecialchars($prenom) . "<br>";
    echo "Sexe : " . htmlspecialchars($sexe) . "<br>";

    // Afficher un message selon le sexe
    if ($sexe == "M") {

        echo "<h3>Bonjour Monsieur "
            . htmlspecialchars($prenom) . " "
            . htmlspecialchars($nom) . "</h3>";
    } else if ($sexe == "F") {

        echo "<h3>Bonjour Madame "
            . htmlspecialchars($prenom) . " "
            . htmlspecialchars($nom) . "</h3>";
    }

    ?>

    <hr>

    <!-- ==================================
        Question 2 : DateTime et diff()
        ================================== -->

    <h2>Question 2 : Jours restants</h2>

    <?php

    $aujourd_hui = new DateTime();

    $fin_semestre = new DateTime("2027-01-15");

    $difference = $aujourd_hui->diff($fin_semestre);

    if ($fin_semestre < $aujourd_hui) {

        echo "Le semestre est terminé.";
    } else {

        echo "Il reste " . $difference->days
            . " jours avant la fin du semestre.";
    }

    ?>

    <hr>

    <!-- ==================================
        Question 3 : checkdate()
        ================================== -->

    <h2>Question 3 : Vérifier une date</h2>

    <form method="POST" action="">

        <label>Jour :</label>
        <input type="number" name="jour" required>

        <br><br>

        <label>Mois :</label>
        <input type="number" name="mois" required>

        <br><br>

        <label>Année :</label>
        <input type="number" name="annee" required>

        <br><br>

        <button type="submit" name="verifier">
            Vérifier la date
        </button>

    </form>

    <?php

    if (isset($_POST["verifier"])) {

        $jour = (int) $_POST["jour"];
        $mois = (int) $_POST["mois"];
        $annee = (int) $_POST["annee"];

        if (checkdate($mois, $jour, $annee)) {

            echo "<h3>Date valide</h3>";
        } else {

            echo "<h3>Date invalide</h3>";
        }
    }

    ?>

    <?php
    // Inclure le footer
    include __DIR__ . "/../includes/pied_inc.php";
    ?>

</body>

</html>

<?php
//Observez l'URL dans la barre d'adresse après l'envoi.
//http://localhost:8000/data/info.php?nom=saber&prenom=hiba&sexe=F
//on observe que les informations sont passées dans l'URL après le ? et séparées par le &. On peut donc passer des informations à une page web en les mettant dans l'URL.
?>