<?php
session_start();

require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT email, password_hash FROM users WHERE email = :email");
    $stmt->execute([":email" => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password_hash"])) {
        $_SESSION["email"] = $user["email"];
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Email ou mot de passe incorrect";
    }
}
?>

<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Connexion</title>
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
  <p style="font-size: 40px">Se connecter</p>
  <br>
  <label>Email</label>
  <input type="email" name="email" required>
  <br>
  <label>Mot de passe</label>
  <input type="password" name="password" required>
  <br><br>
  <button type="submit">Envoyer</button>
  <br>
    <?php if ($message !== ""): ?>
      <span><?= htmlspecialchars($message) ?></span>
    <?php endif; ?>
  <br>
  <br>
  <a href="signin.php">Pas de compte ? Créer un compte ici</a>
</form>

</body>
</html>