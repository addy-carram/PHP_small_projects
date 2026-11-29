<?php

require __DIR__ . '/config.php';

// erorile de validare (se afișează o singură dată)
$erori = preiaErori();

// READ: citim produsele împreună cu numele categoriei.
$interogare = $pdo->query(
    'SELECT p.id, p.denumire, p.pret, p.stoc, c.denumire AS categorie
     FROM produse p
     INNER JOIN categorii c ON p.categorie_id = c.id
     ORDER BY p.denumire'
);
$produse = $interogare->fetchAll();

// categoriile pentru lista din formularul de adăugare
$categorii = $pdo->query(
    'SELECT id, denumire FROM categorii ORDER BY denumire'
)->fetchAll();

// deconectare explicită, după ce am terminat interogările.
$interogare = null;
$pdo = null;

$mesaje = [
    'adaugat'   => 'Produsul a fost adăugat.',
    'modificat' => 'Datele produsului au fost modificate.',
    'sters'     => 'Produsul a fost șters.'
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

<body class="tema-produse">
<main>

    <header>
        <nav>
            <!-- on produse pages -->
<a href="index.php" class="activ">Produse</a>
<a href="categorii.php">Categorii</a>


        </nav>
    </header>
    <div class="tabel-antet">
    <div>
        <strong>Produse</strong>
        <span>Magazin · <?= count($produse) ?> înregistrări</span>
    </div>
    <div class="antet-dreapta">
        
        <a href="adauga_produse.php" class="buton">+ Adaugă produs</a>
    </div>
</div>

    <h1>Gestionarea produselor</h1>

    <?php if (isset($mesaje[$rezultat])): ?>
        <p class="mesaj"><?= h($mesaje[$rezultat]) ?></p>
    <?php endif; ?>

    <?php foreach ($erori as $eroare): ?>
        <p class="eroare"><?= h($eroare) ?></p>
    <?php endforeach; ?>

    <section>

        <div class="tabel-scroll">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produs</th>
                        <th>Categorie</th>
                        <th>Preț</th>
                        <th>Stoc</th>
                        <th>Acțiuni</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($produse as $produs): ?>
                        <tr>
                            <td><?= h($produs['id']) ?></td>
                            <td><?= h($produs['denumire']) ?></td>
                            <td><?= h($produs['categorie']) ?></td>
                            <td><?= h($produs['pret']) ?></td>
                            <td><?= h($produs['stoc']) ?></td>
                            <td class="actiuni">
                                <a href="modifica_produse.php?id=<?= urlencode((string) $produs['id']) ?>">
                                    Modifică
                                </a>

                                <form action="sterge_produse.php" method="post"
                                      onsubmit="return confirm('Ștergi acest produs?');">

                                    <input type="hidden" name="token_formular"
                                           value="<?= h($_SESSION['token_formular']) ?>">

                                    <input type="hidden" name="id"
                                           value="<?= h($produs['id']) ?>">

                                    <button type="submit" class="pericol">
                                        Șterge
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$produse): ?>
                        <tr>
                            <td colspan="6">Nu există produse în tabelă.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

</main>
</body>
</html>