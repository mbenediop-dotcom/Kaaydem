<?php
session_start();

if(!isset($_SESSION['nom']))
{
    header("Location: connexion.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard KaayDem</title>
</head>
<body>

<h1>Bienvenue <?php echo $_SESSION['nom']; ?> !</h1>

<p>Vous êtes connecté à KaayDem.</p>

<br>

<a href="ajouter_trajet.php">Ajouter un trajet</a>

<br><br>

<a href="liste_trajets.php">Voir les trajets</a>

<br><br>

<a href="deconnexion.php">Déconnexion</a>

</body>
</html>