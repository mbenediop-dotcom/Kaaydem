<?php

$host = "localhost";
$dbname = "kaaydem";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

 +//   echo "Connexion réussie";

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}

?>