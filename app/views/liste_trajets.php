<?php
require_once("../../config/database.php");

$sql = "SELECT * FROM trajets ORDER BY id DESC";
$stmt = $pdo->query($sql);
$trajets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>KaayDem - Trajets</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Segoe UI, sans-serif;
    background:linear-gradient(135deg,#0d6efd,#6f42c1);
    min-height:100vh;
    padding:40px;
}

.container{
    max-width:1000px;
    margin:auto;
}

.header{
    background:white;
    padding:25px;
    border-radius:20px;
    text-align:center;
    margin-bottom:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
}

.header h1{
    color:#0d6efd;
}

.header p{
    color:#666;
    margin-top:10px;
}

.card{
    background:white;
    border-radius:20px;
    padding:25px;
    margin-bottom:20px;
    box-shadow:0 8px 20px rgba(0,0,0,0.1);
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.trajet h2{
    color:#0d6efd;
    margin-bottom:10px;
}

.info{
    color:#555;
    line-height:1.8;
}

.btn{
    background:#0d6efd;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:10px;
    font-weight:bold;
}

.btn:hover{
    background:#084298;
}

.retour{
    display:inline-block;
    margin-top:20px;
    background:#198754;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:10px;
}

@media(max-width:768px){

.card{
    flex-direction:column;
    text-align:center;
}

.btn{
    margin-top:15px;
}

}

</style>

</head>

<body>

<div class="container">

<div class="header">
    <h1>🚗 KaayDem</h1>
    <p>Plateforme de covoiturage étudiant</p>
</div>

<?php foreach($trajets as $trajet): ?>

<div class="card">

<div class="trajet">

<h2>
<?= $trajet['depart']; ?>
➜
<?= $trajet['arrivee']; ?>
</h2>

<div class="info">
📅 <?= $trajet['date_heure']; ?><br>
👥 <?= $trajet['places']; ?> places<br>
💰 <?= $trajet['prix']; ?> FCFA
</div>

</div>

<div>
<a href="#" class="btn">Réserver</a>
</div>

</div>

<?php endforeach; ?>

<a href="dashboard.php" class="retour">
⬅ Retour Dashboard
</a>

</div>

</body>
</html>