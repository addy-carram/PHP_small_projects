<?php
require __DIR__ . '/config.php';

// POST: validăm și salvăm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificaFormular();

    $rezultat = validareProdus($pdo, $_POST);
    if ($rezultat['erori']) {
        redirectEroare($rezultat['erori'], 'adauga_produse.php');
    }

    $sql = 'INSERT INTO produse (denumire, pret, stoc, categorie_id)
            VALUES (:denumire, :pret, :stoc, :categorie_id)';
    $cerere = $pdo->prepare($sql);
    $cerere->execute([
        'denumire'     => $rezultat['date']['denumire'],
        'pret'         => $rezultat['date']['pret'],
        'stoc'         => $rezultat['date']['stoc'],
        'categorie_id' => $rezultat['date']['categorie_id'],
    ]);

    $cerere = null;
    $pdo = null;
    header('Location: index.php?rezultat=adaugat');
    exit;
}

// GET: afișăm formularul
$erori = preiaErori();

$categorii = $pdo->query(
    'SELECT id, denumire FROM categorii ORDER BY denumire'
)->fetchAll();

$pdo = null;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Adaugă produs</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="tema-produse">
    <main>
        <header>
            <nav>
                <a href="index.php" class="activ">Produse</a>
                <a href="categorii.php">Categorii</a>
            </nav>
        </header>

        <h1>Adaugă un produs</h1>

        <?php foreach ($erori as $eroare): ?>
            <p class="eroare"><?= h($eroare) ?></p>
        <?php endforeach; ?>

        <?php if (!$categorii): ?>
            <p class="eroare">
                Nu există nicio categorie. Adaugă mai întâi una în
                <a href="adauga_categorii.php">Categorii</a>.
            </p>
        <?php else: ?>
            <form action="adauga_produse.php" method="post" class="formular">
                <input type="hidden" name="token_formular"
                       value="<?= h($_SESSION['token_formular']) ?>">

                <label>Denumire
                    <input type="text" name="denumire" maxlength="150" required>
                </label>

                <label>Categorie
                    <select name="categorie_id" required>
                        <?php foreach ($categorii as $categorie): ?>
                            <option value="<?= h($categorie['id']) ?>">
                                <?= h($categorie['denumire']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>

                <label>Preț
                    <input type="number" name="pret" step="0.01" min="0" required>
                </label>

                <label>Stoc
                    <input type="number" name="stoc" min="0" required>
                </label>

                <button type="submit">Adaugă produsul</button>
            </form>
        <?php endif; ?>

        <p><a href="index.php">Înapoi la lista produselor</a></p>
    </main>
</body>
</html>