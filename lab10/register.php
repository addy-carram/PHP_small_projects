<?php
require __DIR__ . '/db.php';

$name = '';
$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim((string)($_POST['name'] ?? ''));
    $email    = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    // validare pe server
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors[] = 'Numele trebuie să aibă între 2 și 100 de caractere.';
    }
    if (mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Introdu o adresă de e-mail validă (maximum 150 de caractere).';
    }
    if (mb_strlen($password) < 8) {
        $errors[] = 'Parola trebuie să aibă cel puțin 8 caractere.';
    }

    if (!$errors) {
        try {
            // e-mailul există deja?
            $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();

            if ($stmt->get_result()->fetch_assoc()) {
                $errors[] = 'Există deja un cont cu acest e-mail.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $hash);
                $stmt->execute();

                header('Location: login.php?registered=1');
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {        // duplicat apărut între verificare și inserare
                $errors[] = 'Există deja un cont cu acest e-mail.';
            } else {
                error_log($e->getMessage());
                $errors[] = 'Contul nu a putut fi creat. Încearcă din nou.';
            }
        }
    }
}

function h(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Creează cont • MiniNotes</title>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=DM+Sans:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="sheet" style="text-align:center">
    <h1><span class="sticker">MiniNotes</span></h1>

    <div class="card" style="text-align:left">
      <h2>Creează cont</h2>

      <?php foreach ($errors as $error): ?>
        <p class="msg msg-error" role="alert"><?= h($error) ?></p>
      <?php endforeach; ?>

      <form method="post" action="register.php">
        <label for="name">Nume</label>
        <input type="text" id="name" name="name" value="<?= h($name) ?>"
               minlength="2" maxlength="100" autocomplete="name" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= h($email) ?>"
               maxlength="150" autocomplete="email" required>

        <label for="password">Parolă (minimum 8 caractere)</label>
        <input type="password" id="password" name="password"
               minlength="8" autocomplete="new-password" required>

        <button type="submit" class="btn">Creează cont</button>
      </form>

      <p>Ai deja cont? <a href="login.php">Autentifică-te</a></p>
    </div>
  </main>
  <script src="script.js"></script>
</body>
</html>