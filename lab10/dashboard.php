<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/db.php';

function h(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

$_SESSION['visits'] = ($_SESSION['visits'] ?? 0) + 1;

$errors  = [];
$title   = '';
$content = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // verificare CSRF, numai la trimiterea formularului
    if (empty($_SESSION['csrf']) ||
        !is_string($_POST['csrf'] ?? null) ||
        !hash_equals($_SESSION['csrf'], $_POST['csrf'])) {
        http_response_code(403);
        exit('Cerere invalidă.');
    }

    // ștergerea unei notițe proprii
    if (($_POST['action'] ?? '') === 'delete') {
        $noteId = filter_var($_POST['note_id'] ?? null, FILTER_VALIDATE_INT);
        if ($noteId !== false && $noteId > 0) {
            try {
                $stmt = $conn->prepare(
                    "DELETE FROM notes WHERE id = ? AND user_id = ?"
                );
                $stmt->bind_param("ii", $noteId, $_SESSION['user_id']);
                $stmt->execute();
            } catch (mysqli_sql_exception $e) {
                error_log($e->getMessage());
            }
        }
        header('Location: dashboard.php');
        exit;
    }

    // adăugarea unei notițe
    $title   = trim((string)($_POST['title'] ?? ''));
    $content = trim((string)($_POST['content'] ?? ''));

    if (mb_strlen($title) < 1 || mb_strlen($title) > 150) {
        $errors[] = 'Titlul trebuie să aibă între 1 și 150 de caractere.';
    }
    if ($content === '') {
        $errors[] = 'Conținutul notiței este obligatoriu.';
    }

    if (!$errors) {
        try {
            $stmt = $conn->prepare(
                "INSERT INTO notes (user_id, title, content) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("iss", $_SESSION['user_id'], $title, $content);
            $stmt->execute();

            header('Location: dashboard.php');   // evită retrimiterea la refresh
            exit;
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $errors[] = 'Notița nu a putut fi salvată. Încearcă din nou.';
        }
    }
}

$notes = null;
try {
    $stmt = $conn->prepare(
        "SELECT id, title, content FROM notes WHERE user_id = ? ORDER BY id DESC"
    );
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $notes = $stmt->get_result();
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $errors[] = 'Notițele nu au putut fi încărcate.';
}
?>
<!doctype html>
<html lang="ro">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Notițele mele • MiniNotes</title>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@700;800&family=DM+Sans:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body data-name="<?= h($_SESSION['name']) ?>">
  <main class="sheet">
    <h1><span class="sticker">Salut, <?= h($_SESSION['name']) ?>!</span></h1>
    <p>Ai accesat această pagină de <strong><?= (int)$_SESSION['visits'] ?></strong> ori în sesiunea curentă.</p>

    <form method="post" action="logout.php">
      <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
      <button type="submit" class="btn btn-light">Deconectare</button>
    </form>

    <div class="card" style="margin-left:0">
      <h2>Adaugă o notiță</h2>

      <?php foreach ($errors as $error): ?>
        <p class="msg msg-error" role="alert"><?= h($error) ?></p>
      <?php endforeach; ?>

      <form method="post" action="dashboard.php">
        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
        <input type="hidden" name="action" value="add">

        <label for="title">Titlul notiței</label>
        <input type="text" id="title" name="title" value="<?= h($title) ?>"
               maxlength="150" data-counter required>

        <label for="content">Conținutul notiței</label>
        <textarea id="content" name="content" required><?= h($content) ?></textarea>

        <button type="submit" class="btn">Salvează</button>
      </form>
    </div>

    <h2>Notițele mele</h2>
    <div class="notes">
      <?php if ($notes && $notes->num_rows > 0): ?>
        <?php while ($note = $notes->fetch_assoc()): ?>
          <article class="card note">
            <h3><?= h($note['title']) ?></h3>
            <p><?= nl2br(h($note['content'])) ?></p>

            <form method="post" action="dashboard.php"
                  onsubmit="return confirm('Ștergi această notiță?');">
              <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="note_id" value="<?= (int)$note['id'] ?>">
              <button type="submit" class="btn btn-light">Șterge</button>
            </form>
          </article>
        <?php endwhile; ?>
      <?php else: ?>
        <p>Nu ai nicio notiță încă.</p>
      <?php endif; ?>
    </div>
  </main>
  <script src="script.js"></script>
</body>
</html>