<?php

define("NOTE_MIN", 0);
define("NOTE_MAX", 20);

$erreurs = [];

// Champ nom
if (!isset($_POST["nom"]) || empty(trim($_POST["nom"]))) {
    $erreurs[] = "Le nom est obligatoire";
}

// Champ note_info
if (!isset($_POST["note_info"]) || trim($_POST["note_info"]) === "") {
    $erreurs[] = "La note d'informatique est obligatoire";
} elseif (!is_numeric($_POST["note_info"]) || $_POST["note_info"] < NOTE_MIN || $_POST["note_info"] > NOTE_MAX) {
    $erreurs[] = "Note informatique invalide (entre 0 et 20)";
}

// Champ note_math
if (!isset($_POST["note_math"]) || trim($_POST["note_math"]) === "") {
    $erreurs[] = "La note de mathématiques est obligatoire";
} elseif (!is_numeric($_POST["note_math"]) || $_POST["note_math"] < NOTE_MIN || $_POST["note_math"] > NOTE_MAX) {
    $erreurs[] = "Note mathématiques invalide (entre 0 et 20)";
}

if (empty($erreurs)) {
    $nom = htmlspecialchars($_POST["nom"]);
    $note_info = htmlspecialchars($_POST["note_info"]);
    $note_math = htmlspecialchars($_POST["note_math"]);

    echo "<h2>Récapitulatif</h2>";
    echo "<table border='1'>";
    echo "<tr><th>Nom</th><th>Note Info</th><th>Note Math</th></tr>";
    echo "<tr><td>$nom</td><td>$note_info</td><td>$note_math</td></tr>";
    echo "</table>";

    ##----- Partie 5 : Fichiers CSV et JSON -----##
    #--- Exercice 5.1 : Écriture dans un fichier CSV ---#
    $fichier = fopen("notes.csv", "a");
    if ($fichier) {
        fputcsv($fichier, [trim($_POST["nom"]), $_POST["note_info"], $_POST["note_math"]], ";");
        fclose($fichier);
    }
} else {
    echo "<h2>Messages d'erreur</h2>";
    foreach ($erreurs as $erreur) {
        echo htmlspecialchars($erreur) . "<br>";
    }
}

// Questions :
// Pourquoi préférer POST à GET pour un mot de passe ?
// --> GET affiche les données en clair dans l'URL (visible dans la barre d'adresse, l'historique et les journaux du serveur), alors que POST les envoie de manière invisible dans le corps de la requête (à toujours coupler avec HTTPS pour chiffrer les données).
// Que contient $_REQUEST ?
// --> C'est un tableau associatif PHP qui regroupe par défaut les données envoyées via $_GET, $_POST et $_COOKIE (bien qu'il soit préférable d'utiliser $_POST ou $_GET directement pour plus de sécurité).
// Question 5.1 : que se passerait-il avec le mode "w" au lieu de "a" ?
// --> Le mode "w" écraserait le contenu existant du fichier à chaque ouverture, ne conservant que la dernière saisie. Le mode "a" ajoute les nouvelles entrées à la fin du fichier sans supprimer les précédentes.
