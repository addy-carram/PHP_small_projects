<?php

require __DIR__ . '/config.php';

// erorile de validare (se afișează o singură dată)
$erori = preiaErori();

// READ: citim categoriile din tabelă.
$interogare = $pdo->query(
    'SELECT id, denumire, descriere FROM categorii ORDER BY denumire'
);

$categorii = $interogare->fetchAll();

// deconectare explicită, după ce am terminat interogarea.
$interogare = null;
$pdo = null;

$mesaje = [
    'adaugat'   => 'Categoria a fost adăugată.',
    'modificat' => 'Datele categoriei au fost modificate.',
    'sters'     => 'Categoria a fost ștearsă.'
];

$rezultat = (string) ($_GET['rezultat'] ?? '');

?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Magazin de electrocasnice</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="tema-categorii">
<main>

    <header>
        <nav>
         <!-- on categorii pages -->
<a href="index.php">Produse</a>
<a href="categorii.php" class="activ">Categorii</a>
        </nav>
    </header>
    <div class="tabel-antet">
    <div>
        <strong>Categorii</strong>
        <span>Catalog · <?= count($categorii) ?> înregistrări</span>
    </div>
    <div class="antet-dreapta">
        <a href="adauga_categorii.php" class="buton">+ Adaugă categorie</a>
    </div>
</div>

    <h1>Gestionarea categoriilor</h1>

    <?php if (isset($mesaje[$rezultat])): ?>
        <p class="mesaj"><?= h($mesaje[$rezultat]) ?></p>
    <?php endif; ?>

    <?php foreach ($erori as $eroare): ?>
        <p class="eroare"><?= h($eroare) ?></p>
    <?php endforeach; ?>

     <section>
        <h2>2. Lista categoriilor </h2>

        <div class="tabel-scroll">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Denumire</th>
                        <th>Descriere</th>
                        <th>Acțiuni</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($categorii as $categorie): ?>
                        <tr>
                            <td><?= h($categorie['id']) ?></td>
                            <td><?= h($categorie['denumire']) ?></td>
                            <td><?= h($categorie['descriere']) ?></td>

                            <td class="actiuni">
                                <a href="modifica_categorii.php?id=<?= urlencode((string) $categorie['id']) ?>">
                                    Modifică
                                </a>

                                <form action="sterge_categorii.php" method="post"
                                      onsubmit="return confirm('Ștergi această categorie?');">

                                    <input type="hidden" name="token_formular"
                                           value="<?= h($_SESSION['token_formular']) ?>">

                                    <input type="hidden" name="id"
                                           value="<?= h($categorie['id']) ?>">

                                    <button type="submit" class="pericol">
                                        Șterge
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$categorii): ?>
                        <tr>
                            <td colspan="4">Nu există categorii în tabelă.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>
</body>
</html>