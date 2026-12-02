<?php
//3. `deconnexion.php` : videz les variables de session (`session_unset()`), détruisez la session (`session_destroy()`), puis redirigez vers `login.php`.
session_start();

session_unset();

session_destroy();

header("Location: login.php");
exit;
?>
