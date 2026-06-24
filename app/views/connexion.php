<?php
session_start();
require_once("../../config/database.php");

$message = "";

if(isset($_POST['connexion']))
{
    $email = $_POST['email'];
    $motdepasse = $_POST['motdepasse'];

    $sql = "SELECT * FROM utilisateurs WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user)
    {
        $_SESSION['nom'] = $user['nom'];

        header("Location: dashboard.php");
        exit();
    }
    else
    {
        $message = "Utilisateur introuvable";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Connexion KaayDem</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI,sans-serif;
}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0d6efd,#6f42c1);
}

.card{
width:400px;
background:white;
padding:40px;
border-radius:20px;
box-shadow:0 10px 30px rgba(0,0,0,0.2);
text-align:center;
}

.logo{
font-size:60px;
margin-bottom:10px;
}

h1{
color:#0d6efd;
margin-bottom:10px;
}

p{
color:#666;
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
border:none;
border-radius:10px;
background:#0d6efd;
color:white;
font-size:16px;
cursor:pointer;
}

button:hover{
background:#084298;
}

.error{
background:#ffe5e5;
color:red;
padding:10px;
border-radius:8px;
margin-bottom:15px;
}

.link{
margin-top:15px;
}

.link a{
color:#0d6efd;
text-decoration:none;
}

</style>
</head>

<body>

<div class="card">

<div class="logo">🚗</div>

<h1>KaayDem</h1>

<p>Connexion à votre compte</p>

<?php if(!empty($message)){ ?>
<div class="error">
<?php echo $message; ?>
</div>
<?php } ?>

<form method="POST">

<input
type="email"
name="email"
placeholder="Adresse e-mail"
required>

<input
type="password"
name="motdepasse"
placeholder="Mot de passe"
required>

<button
type="submit"
name="connexion">
Se connecter
</button>

</form>

<div class="link">
<a href="inscription.php">
Créer un compte
</a>
</div>

</div>

</body>
</html>