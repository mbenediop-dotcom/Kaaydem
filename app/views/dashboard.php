<?php
session_start();

if(!isset($_SESSION['nom'])){
    header("Location: connexion.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard KaayDem</title>

<style>

body{
    margin:0;
    font-family:Arial, sans-serif;
    background:linear-gradient(135deg,#0d6efd,#6f42c1);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.card{
    background:white;
    width:500px;
    padding:40px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.logo{
    font-size:60px;
}

h1{
    color:#0d6efd;
}

p{
    color:#555;
}

.btn{
    display:inline-block;
    margin:10px;
    padding:12px 20px;
    text-decoration:none;
    border-radius:10px;
    color:white;
    font-weight:bold;
}

.ajout{
    background:#0d6efd;
}

.liste{
    background:#198754;
}

.logout{
    background:#dc3545;
}

.btn:hover{
    opacity:0.9;
}

</style>
</head>

<body>

<div class="card">

<div class="logo">🚗</div>

<h1>Bienvenue <?php echo $_SESSION['nom']; ?> 👋</h1>

<p>Plateforme de covoiturage étudiant KaayDem</p>

<a class="btn ajout" href="ajouter_trajet.php">
Ajouter un trajet
</a>

<a class="btn liste" href="liste_trajets.php">
Voir les trajets
</a>

<a class="btn logout" href="deconnexion.php">
Déconnexion
</a>

<a href="inscription.php" class="btn">
👤 Inscription utilisateur
</a>

</div>

</body>
</html>