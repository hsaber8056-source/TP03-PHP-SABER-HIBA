
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = trim($_POST["login"]);

    if (!empty($login)) {

        // Enregistrer le login dans la session
        $_SESSION["login"] = $login;

        // Cookie du dernier login
        setcookie(
            "dernier_login",
            $login,
            time() + 86400,
            "/"
        );

        // Tableau des informations
        $donnees = [
            "login" => $login,
            "date_connexion" => date("d/m/Y H:i:s")
        ];

        // Transformer le tableau en JSON
        $json = json_encode($donnees);

        // Enregistrer le JSON dans un cookie
        setcookie(
            "informations",
            $json,
            time() + 86400,
            "/"
        );

        // Redirection
        header("Location: profil.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
</head>
<body>

    <h1>Page de connexion</h1>

    <form method="POST" action="">

        <label>Login :</label>

        <input
            type="text"
            name="login"
            value="<?php echo htmlspecialchars($_COOKIE["dernier_login"] ?? ""); ?>"
            required
        >

        <button type="submit">Se connecter</button>

    </form>

</body>
</html>
