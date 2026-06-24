<?php
require_once("../../config/database.php");

$message = "";

if(isset($_POST['ajouter']))
{
    $depart = $_POST['depart'];
    $arrivee = $_POST['arrivee'];
    $date = $_POST['date'];
    $places = $_POST['places'];
    $prix = $_POST['prix'];

    $sql = "INSERT INTO trajets
    (conducteur_id, depart, arrivee, date_heure, places, prix)
    VALUES (1, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $depart,
        $arrivee,
        $date,
        $places,
        $prix
    ]);

    $message = "✅ Trajet ajouté avec succès !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Ajouter un trajet</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI,sans-serif;
}

body{
background:linear-gradient(135deg,#0d6efd,#6f42c1);
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:20px;
}

.card{
background:white;
width:500px;
padding:35px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

.logo{
font-size:55px;
text-align:center;
margin-bottom:10px;
}

h1{
text-align:center;
color:#0d6efd;
margin-bottom:20px;
}

input{
width:100%;
padding:12px;
margin-bottom:15px;
border:1px solid #ddd;
border-radius:10px;
}

button{
width:100%;
padding:12px;
background:#0d6efd;
color:white;
border:none;
border-radius:10px;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#084298;
}

.success{
background:#d1e7dd;
color:#0f5132;
padding:10px;
border-radius:10px;
margin-bottom:15px;
text-align:center;
}

.retour{
display:block;
margin-top:15px;
text-align:center;
text-decoration:none;
color:#0d6efd;
}

</style>

</head>

<body>

<div class="card">

<div class="logo">🚗</div>

<h1>Ajouter un trajet</h1>

<?php if(!empty($message)){ ?>
<div class="success">
<?php echo $message; ?>
</div>
<?php } ?>

<form method="POST">

<input
type="text"
name="depart"
placeholder="Ville de départ"
required>

<input
type="text"
name="arrivee"
placeholder="Ville d'arrivée"
required>

<input
type="datetime-local"
name="date"
required>

<input
type="number"
name="places"
placeholder="Nombre de places"
required>

<input
type="number"
name="prix"
placeholder="Prix"
required>

<button
type="submit"
name="ajouter">
🚗 Ajouter le trajet
</button>

</form>

<a href="dashboard.php" class="retour">
⬅ Retour Dashboard
</a>

</div>

</body>
</html>