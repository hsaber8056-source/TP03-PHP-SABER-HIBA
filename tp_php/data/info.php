<?php
$nom =$_GET["nom"]?? "";
$prenom =$_GET["prenom"]?? "";
$sexe =$_GET["sexe"]?? "";
echo "Nom : ".$nom."<br>";
echo "Prenom : ".$prenom."<br>";
echo "Sexe : ".$sexe."<br>";
//Dans info.php, affichez « Bonjour Monsieur » ou « Bonjour Madame » suivi du prénom et du nom, selon le sexe choisi.
if($sexe=="M"){
    echo "<br><h3> Bonjour Monsieur ".$prenom." ".$nom."</h3>";
}
else if($sexe=="F"){
    echo "<br><h3> Bonjour Madame ".$prenom." ".$nom."</h3>";
}
//Observez l'URL dans la barre d'adresse après l'envoi.
//http://localhost:8000/data/info.php?nom=saber&prenom=hiba&sexe=F
//on observe que les informations sont passées dans l'URL après le ? et séparées par le &. On peut donc passer des informations à une page web en les mettant dans l'URL.
?>