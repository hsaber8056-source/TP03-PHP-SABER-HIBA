<?php
##-----Exercice 5.2 : Lecture d'un fichier CSV---##
//testez l'existence du fichier avec file_exists() ;
$chemin = "notes.csv";
if (!file_exists($chemin)) {
    echo "Erreur: le fichier $chemin n'existe pas.<br>";
    exit;
} 
$fichier = fopen($chemin, "r");
if ($fichier === false) {
    echo "Erreur: Impossible d'ouvrir le fichier $chemin.<br>";
    exit;
}
$sommeMoyenne = 0;
$nbApprenants = 0;

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>liste</title>
</head>

<body>
    <h2>Liste de tous les apprenants</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>Nom</th>
            <th>Info</th>
            <th>Math</th>
            <th>Moyenne</th>
            <th>Mention</th>
        </tr>
</body>

</html>
<?php
while (($ligne = fgetcsv($fichier, 1000, ";")) !== false) {
    $nom = htmlspecialchars($ligne[0]);
    $note_info = htmlspecialchars($ligne[1]);
    $note_math = htmlspecialchars($ligne[2]);
    $moyenne = ($note_info + $note_math) / 2;
    $sommeMoyenne += $moyenne;
    $nbApprenants++;

    // Déterminer la mention
    if ($moyenne >= 16) {
        $mention = "Très bien";
    } elseif ($moyenne >= 14) {
        $mention = "Bien";
    } elseif ($moyenne >= 12) {
        $mention = "Assez bien";
    } elseif ($moyenne >= 10) {
        $mention = "Passable";
    } else {
        $mention = "Insuffisant";
    }

    echo "<tr>";
    echo "<td>$nom</td>";
    echo "<td>$note_info</td>";
    echo "<td>$note_math</td>";
    echo "<td>" . round($moyenne, 2) . "</td>";
    echo "<td>$mention</td>";
    echo "</tr>";
}
fclose($fichier);
echo "</table>";
if ($nbApprenants > 0) {
    $moyenneGenerale = round($sommeMoyenne / $nbApprenants,2);
    echo "<tr><td colspan='3'>Moyenne générale</td><td colspan='2'>$moyenneGenerale</td></tr>";
}
echo "<hr>";
##-----Exercice 5.3 : Lecture « bas niveau »---##,
//Relisez le même fichier avec fgets(), feof() et explode(';', $ligne). Comparez avec fgetcsv() : quels sont les avantages et inconvénients de chaque approche ?
$fichier2 = fopen($chemin, "r");
if ($fichier2 !== false) {
    echo "<ul>";
    while (!feof($fichier2)) {
        $ligne = fgets($fichier2);
        if ($ligne !== false && trim($ligne) !== '') {
            $colones = explode(';', trim($ligne));
            $nom = htmlspecialchars($colones[0]);
            $note_info = htmlspecialchars($colones[1]);
            $note_math = htmlspecialchars($colones[2]);
            echo "<li><strng>" . $nom . "</strong> : Info = " . $note_info . " | Math = " . $note_math . "</li><br>";
        }
    }
    echo "</ul>";
fclose($fichier2);
}
?>