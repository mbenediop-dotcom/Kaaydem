<?php
require_once "../../config/database.php";

if(isset($_POST['inscrire']))
{
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $motdepasse = password_hash($_POST['motdepasse'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilisateurs(nom, prenom, email, mot_de_passe, role)
            VALUES(?, ?, ?, ?, ?)";

    $req = $pdo->prepare($sql);

    $req->execute([
        $nom,
        $prenom,
        $email,
        $motdepasse,
        "passager"
    ]);

    echo "<p>Inscription réussie !</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inscription KaayDem</title>
</head>
<body>

<h2>Inscription KaayDem</h2>

<form method="POST">

    <input type="text" name="nom" placeholder="Nom" required><br><br>

    <input type="text" name="prenom" placeholder="Prénom" required><br><br>

    <input type="email" name="email" placeholder="Email" required><br><br>

    <input type="password" name="motdepasse" placeholder="Mot de passe" required><br><br>

    <button type="submit" name="inscrire">
        S'inscrire
    </button>

</form>

</body>
</html>