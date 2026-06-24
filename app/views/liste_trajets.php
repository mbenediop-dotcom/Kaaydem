<?php
require_once "../../config/database.php";

$sql = "SELECT * FROM trajets";
$req = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des trajets</title>
</head>
<body>

<h2>Liste des trajets</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Départ</th>
        <th>Arrivée</th>
        <th>Date</th>
        <th>Places</th>
        <th>Prix</th>
    </tr>

    <?php while($trajet = $req->fetch()) { ?>

    <tr>
        <td><?php echo $trajet['id']; ?></td>
        <td><?php echo $trajet['depart']; ?></td>
        <td><?php echo $trajet['arrivee']; ?></td>
        <td><?php echo $trajet['date_heure']; ?></td>
        <td><?php echo $trajet['places']; ?></td>
        <td><?php echo $trajet['prix']; ?> FCFA</td>
    </tr>

    <?php } ?>

</table>

</body>
</html>