<?php
session_start();
require_once "../../config/database.php";

if(isset($_POST['connecter']))
{
    $email = $_POST['email'];
    $motdepasse = $_POST['motdepasse'];

    $sql = "SELECT * FROM utilisateurs WHERE email = ?";
    $req = $pdo->prepare($sql);
    $req->execute([$email]);

    $utilisateur = $req->fetch();

    if($utilisateur && password_verify($motdepasse, $utilisateur['mot_de_passe']))
    {
        $_SESSION['nom'] = $utilisateur['nom'];

        header("Location: dashboard.php");
        exit();
    }
    else
    {
        echo "<p>Email ou mot de passe incorrect.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Connexion KaayDem</title>
</head>
<body>

<h2>Connexion KaayDem</h2>

<form method="POST">

    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="password" name="motdepasse" placeholder="Mot de passe" required><br><br>

    <button type="submit" name="connecter">
        Connexion
    </button>

</form>

</body>
</html>