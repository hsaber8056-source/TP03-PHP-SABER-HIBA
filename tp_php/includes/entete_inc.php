<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENTETE INC</title>
</head>
<body>
<!-- ##----Partie 4 : Fichiers externes et formulaires----##
#----Exercice 4.1 : Factorisation de l'interface-----#
Créez includes/entete_inc.php (un titre utilisant la constante ETABLISSEMENT), includes/menu_inc.php (des liens vers les pages du TP) et includes/pied_inc.php.--->

<?php require_once __DIR__ . "/../config.php";?>
<h1><?php echo ETABLISSEMENT; ?></h1>
<hr>


</body>
</html>
