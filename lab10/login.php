<?php
session_start();
require __DIR__ . '/db.php';

function h(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

// utilizatorul deja autentificat merge direct în dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errors = [];
$email  = '';
$remember = false;

// completare automată din cookie, doar dacă e o adresă validă
$cookieEmail = $_COOKIE['remember_email'] ?? '';
if (is_string($cookieEmail) && mb_strlen($cookieEmail) <= 150
    && filter_var($cookieEmail, FILTER_VALIDATE_EMAIL)) {
    $email = $cookieEmail;
    $remember = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    if ($email === '' || $password === '') {
        $errors[] = 'E-mail sau parolă incorectă';
    } else {
        try {
            $stmt = $conn->prepare(
                "SELECT id, name, password FROM users WHERE email = ?"
            );
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();

            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name']    = $user['name'];
                $_SESSION['csrf']    = bin2hex(random_bytes(32));

                if ($remember) {
                    setcookie('remember_email', $email, [
                        'expires'  => time() + 30 * 24 * 60 * 60,
                        'path'     => '/',
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ]);
                } else {
                    setcookie('remember_email', '', time() - 3600, '/');
                }

                header('Location: dashboard.php');
                exit;
            }
            $errors[] = 'E-mail sau parolă incorectă';
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $errors[] = 'A apărut o eroare. Încearcă din nou.';
        }
    }
}
?>
<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Autentificare • MiniNotes</title>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=DM+Sans:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="sheet" style="text-align:center">
    <h1><span class="sticker">MiniNotes</span></h1>

    <div class="card" style="text-align:left">
      <h2>Autentificare</h2>

      <?php if (isset($_GET['registered']) && !$errors): ?>
        <p class="msg msg-ok" role="status">Cont creat. Te poți autentifica.</p>
      <?php endif; ?>

      <?php foreach ($errors as $error): ?>
        <p class="msg msg-error" role="alert"><?= h($error) ?></p>
      <?php endforeach; ?>

      <form method="post" action="login.php">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= h($email) ?>"
               maxlength="150" autocomplete="email" required>

        <label for="password">Parolă</label>
        <input type="password" id="password" name="password"
               autocomplete="current-password" required>

        <label style="font-weight:400">
          <input type="checkbox" name="remember" <?= $remember ? 'checked' : '' ?>>
          Ține minte e-mailul
        </label>
        <br>
        <button type="submit" class="btn">Autentificare</button>
      </form>

      <p>Nu ai cont? <a href="register.php">Creează cont</a></p>
    </div>
  </main>
</body>
<script src="script.js"></script>
</html>