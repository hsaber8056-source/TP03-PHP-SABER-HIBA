<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<nav>
    <h3>MENU PRINCIPAL</h3>

    <a href="../index.php">Accueil</a> |
    <a href="../data/ex01_bases.php">Exercice 1</a> |
    <a href="../data/ex02_flux.php">Exercice 2</a> |
    <a href="../data/ex03_tableaux.php">Exercice 3</a> |
    <a href="../data/info.html">GET</a> |
    <a href="../data/saisie.html">POST</a> |
    <a href="../data/liste.php">Liste</a> |
    <a href="../data/export.php">Export JSON</a>
</nav>
<hr>
<?php
//Expérience 1 : remplacez le nom d'un fichier par un nom inexistant, d'abord avec include, puis avec require. Notez en commentaire ce qui change (type de message, exécution ou non de la suite du script).

//==> include "../data/inexistant.php";
/*-->Type de message : Deux messages de type Warning (avertissement non bloquant signalant que le fichier est introuvable).
--> Exécution de la suite du script : Oui, le script continue de s'exécuter normalement après la ligne 26 car l'instruction include ne bloque pas le programme en cas d'erreur.
*/
//==> require "../data/inexistant.php";
/*--> Type de message : Un Warning (fichier introuvable) suivi d'une Fatal error (erreur bloquante).
--> Exécution de la suite du script : Non, le script s'arrête immédiatement à la ligne 30 car l'instruction require rend le fichier obligatoire. */
//Expérience 2 : incluez deux fois menu_inc.php avec include, puis avec include_once. Qu'observez-vous ?
//include "../includes/menu_inc.php";
//include_once "../includes/menu_inc.php";
/*--> Lorsque vous utilisez include, le fichier menu_inc.php est inclus deux fois, ce qui peut entraîner des redéfinitions de fonctions ou de variables si le fichier contient du code exécutable.*/
?>
</html>
