<?php
$nom = $_POST["nom"]?? "";
$note_info= $_POST["note_info"]?? "";
$note_math= $_POST["note_math"]?? "";
//Dans traitement.php :
//vérifiez avec isset() et empty() que les champs existent ;
$erreurs = [];

// Champ nom
if (!isset($_POST["nom"]) || empty(trim($_POST["nom"]))) {
    $erreurs[] = "Le nom est obligatoire";
}
////chomp note_info:
if(!isset($_POST["note_info"]) || empty($_POST["note_info"])) {
    $erreurs[] = "La note d'information est obligatoire";
}

////champ note_math:
if(!isset($_POST["note_math"]) || empty($_POST["note_math"])) {
    $erreurs[] = "La note de mathématiques est obligatoire";
}
//vérifiez que les notes sont comprises entre NOTE_MIN et NOTE_MAX ;
define("NOTE_MIN", 0);
define("NOTE_MAX", 20);
if (
    $_POST["note_info"] !== "" &&
    isset($_POST["note_info"]) &&
    (!is_numeric($_POST["note_info"]) ||
    $_POST["note_info"] < NOTE_MIN ||
    $_POST["note_info"] > NOTE_MAX)
) {
    $erreurs[] = "Note informatique invalide";
}

if (
    $_POST["note_math"] !== "" &&
    isset($_POST["note_math"]) &&
    (!is_numeric($_POST["note_math"]) ||
    $_POST["note_math"] < NOTE_MIN ||
    $_POST["note_math"] > NOTE_MAX)
) {
    $erreurs[] = "Note mathématiques invalide";
}
//protégez l'affichage avec htmlspecialchars() ;
$nom = htmlspecialchars($_POST["nom"]);
$note_info = htmlspecialchars($_POST["note_info"]);
$note_math = htmlspecialchars($_POST["note_math"]);
//affichez un récapitulatif si tout est valide, sinon un message d'erreur.
if (empty($erreurs)) {

    echo "<h2>Récapitulatif</h2>";

    echo "<table border='1'>";

    echo "<tr>";
    echo "<th>Nom</th>";
    echo "<th>Note Info</th>";
    echo "<th>Note Math</th>";
    echo "</tr>";

    echo "<tr>";
    echo "<td>$nom</td>";
    echo "<td>$note_info</td>";
    echo "<td>$note_math</td>";
    echo "</tr>";

    echo "</table>";

} else {

    echo "<h2>Messages d'erreur</h2>";

    foreach ($erreurs as $erreur) {
        echo htmlspecialchars($erreur) . "<br>";
    }

}
//Questions :
//Pourquoi préférer POST à GET pour un mot de passe ?
//--> GET affiche les données en clair dans l'URL (visible dans la barre d'adresse, l'historique et les journaux du serveur), alors que POST les envoie de manière invisible dans le corps de la requête (à toujours coupler avec HTTPS pour chiffrer les données).
//Que contient $_REQUEST ?
//--> C'est un tableau associatif PHP qui regroupe par défaut les données envoyées via $_GET, $_POST et $_COOKIE (bien qu'il soit préférable d'utiliser $_POST ou $_GET directement pour plus de sécurité).

##-----Partie 5 : Fichiers CSV et JSON---##
#---Exercice 5.1 : Écriture dans un fichier CSV---#
//ouvrez le fichier avec fopen(..., "a") ;
$fichier = fopen("notes.csv", "a");
//écrivez l'enregistrement avec fputcsv() (séparateur ;) ;
fputcsv($fichier, [$nom, $note_info, $note_math], ";");
//fermez le fichier avec fclose().
fclose($fichier);
//Saisissez quatre apprenants pour tester. Question : que se passerait-il avec le mode "w" au lieu de "a" ?
//--> Le mode "w" écraserait le contenu existant du fichier à chaque ouverture, ne conservant que la dernière saisie. Le mode "a" ajoute les nouvelles entrées à la fin du fichier sans supprimer les précédentes.




?>