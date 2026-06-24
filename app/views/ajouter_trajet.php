<?php
require_once "../../config/database.php";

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

    $req = $pdo->prepare($sql);
    $req->execute([
        $depart,
        $arrivee,
        $date,
        $places,
        $prix
    ]);

    echo "Trajet ajouté avec succès !";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un trajet</title>
</head>
<body>

<h2>Ajouter un trajet</h2>

<form method="POST">

    <input type="text" name="depart" placeholder="Départ" required><br><br>

    <input type="text" name="arrivee" placeholder="Arrivée" required><br><br>

    <input type="datetime-local" name="date" required><br><br>

    <input type="number" name="places" placeholder="Nombre de places" required><br><br>

    <input type="number" step="0.01" name="prix" placeholder="Prix" required><br><br>

    <button type="submit" name="ajouter">
        Ajouter trajet
    </button>

</form>

</body>
</html>