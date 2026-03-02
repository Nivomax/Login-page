<?php

require 'db.php';

$message = "";

function base64url_encode(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function jwt_encode(array $payload, string $secret): string {
    $header = ['alg' => 'HS256', 'typ' => 'JWT'];

    $segments = [];
    $segments[] = base64url_encode(json_encode($header, JSON_UNESCAPED_SLASHES));
    $segments[] = base64url_encode(json_encode($payload, JSON_UNESCAPED_SLASHES));

    $signing_input = $segments[0] . "." . $segments[1];
    $signature = hash_hmac('sha256', $signing_input, $secret, true);

    $segments[] = base64url_encode($signature);
    return implode('.', $segments);
}

function is_ajax_request(): bool {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

$JWT_SECRET = "CHANGE_ME_SUPER_SECRET_KEY";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT email, password_hash FROM users WHERE email = :email");
    $stmt->execute([":email" => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user["password_hash"])) {

        if (is_ajax_request()) {
            $now = time();
            $payload = [
                "sub" => $user["email"],
                "iat" => $now,
                "exp" => $now + 3600 
            ];

            $token = jwt_encode($payload, $JWT_SECRET);

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                "ok" => true,
                "token" => $token
            ]);
            exit;
        }

        $message = "Bien connecté";

    } else {

        if (is_ajax_request()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                "ok" => false,
                "message" => "Email ou mot de passe incorrect"
            ]);
            exit;
        }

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

<form method="post" id="loginForm">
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

<script>
document.getElementById('loginForm').addEventListener('submit', async (e) => {
  e.preventDefault();

  const form = e.target;
  const formData = new FormData(form);

  const res = await fetch('login.php', {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: formData
  });

  const data = await res.json();

  let msgEl = form.querySelector('span');
  if (!msgEl) {
    msgEl = document.createElement('span');
    form.appendChild(msgEl);
  }

  if (data.ok) {
    localStorage.setItem('token', data.token);
    msgEl.textContent = 'Bien connecté';
  } else {
    msgEl.textContent = data.message || 'Erreur';
  }
});
</script>

</body>
</html>