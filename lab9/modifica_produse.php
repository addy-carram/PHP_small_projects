<?php
require __DIR__ . '/config.php';

// ID-ul produsului transmis prin link (GET) sau prin formular (POST).
$idprodus = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
) ?: filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idprodus || $idprodus < 1) {
    exit('ID-ul produsului este invalid.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificaFormular();

    // validăm datele
    $rezultat = validareProdus($pdo, $_POST);
    if ($rezultat['erori']) {
        redirectEroare($rezultat['erori'], 'modifica_produse.php?id=' . $idprodus);
    }

    $denumire     = $rezultat['date']['denumire'];
    $categorie_id = $rezultat['date']['categorie_id'];
    $pret         = $rezultat['date']['pret'];
    $stoc         = $rezultat['date']['stoc'];

    // UPDATE: modificăm produsul cu ID-ul indicat.
    $sql = 'UPDATE produse SET denumire = :denumire, categorie_id = :categorie_id,
            pret = :pret, stoc = :stoc WHERE id = :id';
    $cerere = $pdo->prepare($sql);
    $cerere->execute([
        'denumire'     => $denumire,
        'categorie_id' => $categorie_id,
        'pret'         => $pret,
        'stoc'         => $stoc,
        'id'           => $idprodus
    ]);

    $cerere = null;
    $pdo = null;
    header('Location: index.php?rezultat=modificat');
    exit;
}

// erorile de validare (se afișează o singură dată)
$erori = preiaErori();

// READ: încărcăm datele produsului care urmează să fie modificat.
$cerere = $pdo->prepare(
    'SELECT id, denumire, pret, stoc, categorie_id FROM produse WHERE id = :id'
);
$cerere->execute(['id' => $idprodus]);
$produs = $cerere->fetch();

// categoriile pentru lista de selectare
$categorii = $pdo->query(
    'SELECT id, denumire FROM categorii ORDER BY denumire'
)->fetchAll();

$cerere = null;
$pdo = null;

if (!$produs) {
    exit('Produsul nu a fost găsit.');
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifică produsul</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="tema-produse">
    <main>
        <h1>Modifică produsul #<?= h($produs['id']) ?></h1>

        <?php foreach ($erori as $eroare): ?>
            <p class="eroare"><?= h($eroare) ?></p>
        <?php endforeach; ?>

        <form action="modifica_produse.php" method="post" class="formular">
            <input type="hidden" name="token_formular" value="<?= h($_SESSION['token_formular']) ?>">
            <input type="hidden" name="id" value="<?= h($produs['id']) ?>">

            <label>Denumire
                <input type="text" name="denumire" maxlength="150" value="<?= h($produs['denumire']) ?>" required>
            </label>

            <label>Categorie
                <select name="categorie_id" required>
                    <?php foreach ($categorii as $categorie): ?>
                        <option value="<?= h($categorie['id']) ?>"
                            <?= $categorie['id'] == $produs['categorie_id'] ? 'selected' : '' ?>>
                            <?= h($categorie['denumire']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>

            <label>Preț
                <input type="number" name="pret" step="0.01" min="0" value="<?= h($produs['pret']) ?>" required>
            </label>

            <label>Stoc
                <input type="number" name="stoc" min="0" value="<?= h($produs['stoc']) ?>" required>
            </label>

            <button type="submit">Salvează modificările</button>
        </form>

        <p><a href="index.php">Înapoi la lista produselor</a></p>
    </main>
</body>
</html>