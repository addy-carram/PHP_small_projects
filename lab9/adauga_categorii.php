<?php
require __DIR__ . '/config.php';

// POST: validăm și salvăm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificaFormular();

    $rezultat = validareCategorie($_POST);
    if ($rezultat['erori']) {
        redirectEroare($rezultat['erori'], 'adauga_categorii.php');
    }

    $sql = 'INSERT INTO categorii (denumire, descriere)
            VALUES (:denumire, :descriere)';
    $cerere = $pdo->prepare($sql);
    $cerere->execute([
        'denumire'  => $rezultat['date']['denumire'],
        'descriere' => $rezultat['date']['descriere'],
    ]);

    $cerere = null;
    $pdo = null;
    header('Location: categorii.php?rezultat=adaugat');
    exit;
}

// GET: afișăm formularul
$erori = preiaErori();
$pdo = null;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adaugă categorie</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="tema-categorii">
    <main>
        <header>
            <nav>
                <a href="index.php">Produse</a>
                <a href="categorii.php" class="activ">Categorii</a>
            </nav>
        </header>

        <h1>Adaugă o categorie</h1>

        <?php foreach ($erori as $eroare): ?>
            <p class="eroare"><?= h($eroare) ?></p>
        <?php endforeach; ?>

        <form action="adauga_categorii.php" method="post" class="formular">
            <input type="hidden" name="token_formular"
                   value="<?= h($_SESSION['token_formular']) ?>">

            <label>Denumire
                <input type="text" name="denumire" maxlength="100" required>
            </label>

            <label>Descriere
                <input type="text" name="descriere" maxlength="150" required>
            </label>

            <button type="submit">Adaugă categoria</button>
        </form>

        <p><a href="categorii.php">Înapoi la lista categoriilor</a></p>
    </main>
</body>
</html>