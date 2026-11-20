<?php
##-----Exercice 5.2 : Lecture d'un fichier CSV---##
//testez l'existence du fichier avec file_exists() ;
if (!file_exists("notes.csv")) {
    echo "Le fichier notes.csv n'existe pas.";
    exit;
}
//ouvrez-le en lecture et gérez l'échec d'ouverture (message d'erreur puis exit) ;
$fichier = fopen("notes.csv", "r");
if (!$fichier) {
    echo "Erreur lors de l'ouverture du fichier.";
    exit;
}
//lisez-le ligne par ligne avec fgetcsv() dans une boucle while ;

//affichez un tableau HTML : Nom, Info, Math, Moyenne, Mention ;

//affichez la moyenne générale de la classe sous le tableau.



?>