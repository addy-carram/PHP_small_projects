<?php
require __DIR__ . '/config.php';

// ID-ul categoriei transmis prin link (GET) sau prin formular (POST).
$idcategorie = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
) ?: filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idcategorie || $idcategorie < 1) {
    exit('ID-ul categoriei este invalid.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificaFormular();

    // validăm datele
    $rezultat = validareCategorie($_POST);
    if ($rezultat['erori']) {
        redirectEroare($rezultat['erori'], 'modifica_categorii.php?id=' . $idcategorie);
    }

    $denumire  = $rezultat['date']['denumire'];
    $descriere = $rezultat['date']['descriere'];

    // UPDATE: modificăm categoria cu ID-ul indicat.
    $sql = 'UPDATE categorii SET denumire = :denumire, descriere = :descriere
            WHERE id = :id';
    $cerere = $pdo->prepare($sql);
    $cerere->execute([
        'denumire'  => $denumire,
        'descriere' => $descriere,
        'id'        => $idcategorie
    ]);

    $cerere = null;
    $pdo = null;
    header('Location: categorii.php?rezultat=modificat');
    exit;
}

// erorile de validare (se afișează o singură dată)
$erori = preiaErori();

// READ: încărcăm datele categoriei care urmează să fie modificată.
$cerere = $pdo->prepare(
    'SELECT id, denumire, descriere FROM categorii WHERE id = :id'
);
$cerere->execute(['id' => $idcategorie]);
$categorie = $cerere->fetch();

$cerere = null;
$pdo = null;

if (!$categorie) {
    exit('Categoria nu a fost găsită.');
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modifică categoria</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="tema-categorii">
    <main>
        <h1>Modifică categoria #<?= h($categorie['id']) ?></h1>

        <?php foreach ($erori as $eroare): ?>
            <p class="eroare"><?= h($eroare) ?></p>
        <?php endforeach; ?>

        <form action="modifica_categorii.php" method="post" class="formular">
            <input type="hidden" name="token_formular" value="<?= h($_SESSION['token_formular']) ?>">
            <input type="hidden" name="id" value="<?= h($categorie['id']) ?>">

            <label>Denumire
                <input type="text" name="denumire" maxlength="100" value="<?= h($categorie['denumire']) ?>" required>
            </label>

            <label>Descriere
                <input type="text" name="descriere" maxlength="150" value="<?= h($categorie['descriere']) ?>" required>
            </label>

            <button type="submit">Salvează modificările</button>
        </form>

        <p><a href="categorii.php">Înapoi la lista categoriilor</a></p>
    </main>
</body>
</html>