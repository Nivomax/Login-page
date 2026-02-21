<?php
session_start();

if (!isset($_SESSION["email"])) {
    header("Location: login.php");
    exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <style>
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>

<div>
    <p>Bienvenue dans votre espace : <?= htmlspecialchars($_SESSION["email"]) ?></p>
    <p><a href="logout.php">Déconnexion</a></p>
</div>

</body>
</html>