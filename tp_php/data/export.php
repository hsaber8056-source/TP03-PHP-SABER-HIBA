<?php
##----Exercice 5.4 : Sérialisation---##
//1. construisez un tableau associatif des résultats (nom, notes, moyenne) ;
$resultats = [];
$cheminCsv = __DIR__ . "/notes.csv";
$cheminJson = __DIR__ . "/notes.json";

if (file_exists($cheminCsv)) {
    $fichier = fopen($cheminCsv, "r");
    while (($ligne = fgetcsv($fichier, 1000, ";")) !== false) {
        if (count($ligne) < 3) continue; // Ignore les lignes incomplètes
        $nom = trim($ligne[0]);
        $note_info = (float) trim($ligne[1]);
        $note_math = (float) trim($ligne[2]);
        $moyenne = round(($note_info + $note_math) / 2, 2);
        $resultats[] = [
            "nom" => $nom,
            "notes" => [
                "info" => $note_info,
                "math" => $note_math
            ],
            "moyenne" => $moyenne
        ];
    }
    fclose($fichier);
}
//2. écrivez-le dans data/notes.json avec json_encode() et file_put_contents() ;
$json = json_encode(
    $resultats,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

if ($json === false) {
    exit("Erreur : impossible d'encoder les résultats en JSON.");
}

if (file_put_contents($cheminJson, $json) === false) {
    exit("Erreur : impossible d'écrire le fichier notes.json.");
}

//3. relisez-le avec file_get_contents() puis json_decode($json, true) et affichez-le avec print_r() ;
$contenuLu = file_get_contents($cheminJson);

if ($contenuLu === false) {
    exit("Erreur : impossible de lire le fichier notes.json.");
}

$tableauDecode = json_decode($contenuLu, true);
echo "<h3>Contenu du fichier notes.json après lecture et décodage :</h3>";
echo "<pre>";
print_r($tableauDecode);
echo "</pre>";

//4. comparez le résultat de serialize() et celui de json_encode() sur le même tableau.
echo "<hr>";
echo "<h3>Comparaison entre serialize() et json_encode() :</h3>";
echo "<h4>Résultat de serialize() :</h4>";
echo "<pre>" . htmlspecialchars(serialize($resultats), ENT_QUOTES, "UTF-8") . "</pre>";
echo "<h4>Résultat de json_encode() :</h4>";
echo "<pre>" . htmlspecialchars($json, ENT_QUOTES, "UTF-8") . "</pre>";

//5. Question : lequel de ces formats est directement exploitable par une application JavaScript ?
// Le format JSON (produit par json_encode) est directement exploitable par JavaScript.
// Le format serialize() est propre à PHP.

?>