<?php
require 'db.php';
require 'PasswordPolicyService.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $service = new PasswordPolicyService();
    $errors = $service->validate($password, $email);

    if (!empty($errors)) {
        $message = $errors[0];
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (:email, :password)");
            $stmt->execute([
                ":email" => $email,
                ":password" => $hash
            ]);
            $message = "Compte créé avec succès";
        } catch (PDOException $e) {
            $message = "Email déjà utilisé";
        }
    }
}
?>

<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Inscription</title>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        form {
            display: flex;
            flex-direction: column;
        }
    </style>
</head>
<body>

<form method="post">
    <p style="font-size: 40px">Créer un compte</p>

    <label>Email</label>
    <input type="email" name="email" required>
    <br><br>
    <label>Mot de passe</label>
    <input type="password" name="password" required>
    <br><br>
    <button type="submit">Créer un compte</button>
    <br>
    <?php if ($message !== ""): ?>
        <span><?= htmlspecialchars($message) ?></span>
    <?php endif; ?>
    <br>
    <a href="login.php">Se connecter</a>

</form>

</body>
</html>