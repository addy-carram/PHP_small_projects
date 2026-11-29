<?php
// am definit variabilele de conexiune
$host = "localhost";
$db   = "magazin_db";
$user = "root";
$pass = "";

// încerc să mă conectez la baza de date
try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false
        ]
    );
} catch (PDOException $eroare) {
    exit("Conexiunea a eșuat. Verifică datele de conectare.");
}

// ca să ne protejăm contra HTML-ului inclus în baza de date și afișat utilizatorului
function h($valoare): string
{
    return htmlspecialchars((string) $valoare, ENT_QUOTES, 'UTF-8');
}

// creăm un token contra CSRF - Cross Site Request Forgery
session_start();

// verificăm dacă tokenul nu există
if (!isset($_SESSION['token_formular'])) {
    // dacă nu există, îl creăm
    $_SESSION['token_formular'] = bin2hex(random_bytes(16));
    /*
        random_bytes(16) - generează 16 octeți aleatorii
        bin2hex - convertește în caractere hexazecimale
    */
}

// verificăm dacă cel care a transmis formularul este cel care are sesiunea
function verificaFormular(): void
{
    $trimis = (string) ($_POST['token_formular'] ?? '');
    if (!hash_equals($_SESSION['token_formular'], $trimis)) {
        http_response_code(403);
        exit("Formularul este invalid. Mai transmite datele încă o dată.");
    }
}

// salvăm erorile în sesiune și ne întoarcem la pagina indicată
function redirectEroare(array $erori, string $pagina): void
{
    $_SESSION['erori'] = $erori;
    header('Location: ' . $pagina);
    exit;
}

// citim erorile o singură dată (după afișare dispar)
function preiaErori(): array
{
    $erori = $_SESSION['erori'] ?? [];
    unset($_SESSION['erori']);
    return $erori;
}

// VALIDARE CATEGORIE
function validareCategorie(array $date): array
{
    $erori     = [];
    $denumire  = trim((string) ($date['denumire'] ?? ''));
    $descriere = trim((string) ($date['descriere'] ?? ''));

    if ($denumire === '') {
    $erori[] = 'Denumirea categoriei este obligatorie.';
} elseif (mb_strlen($denumire) > 100) {
    $erori[] = 'Denumirea poate avea cel mult 100 de caractere.';
} elseif (preg_match('/\d/u', $denumire)) {
    $erori[] = 'Denumirea categoriei nu poate conține cifre.';
} elseif (!preg_match('/\p{L}/u', $denumire)) {
    $erori[] = 'Denumirea categoriei trebuie să conțină litere.';
}

    if ($descriere === '') {
        $erori[] = 'Descrierea categoriei este obligatorie.';
    } elseif (mb_strlen($descriere) > 150) {
        $erori[] = 'Descrierea poate avea cel mult 150 de caractere.';
    }

    return [
        'erori' => $erori,
        'date'  => ['denumire' => $denumire, 'descriere' => $descriere]
    ];
}

// VALIDARE PRODUS
function validareProdus(PDO $pdo, array $date): array
{
    $erori        = [];
    $denumire     = trim((string) ($date['denumire'] ?? ''));
    $categorie_id = trim((string) ($date['categorie_id'] ?? ''));
    $pret         = trim((string) ($date['pret'] ?? ''));
    $stoc         = trim((string) ($date['stoc'] ?? ''));

    // denumire
    if ($denumire === '') {
    $erori[] = 'Denumirea produsului este obligatorie.';
} elseif (mb_strlen($denumire) > 150) {
    $erori[] = 'Denumirea poate avea cel mult 150 de caractere.';
} elseif (!preg_match('/\p{L}/u', $denumire)) {
    $erori[] = 'Denumirea produsului trebuie să conțină cel puțin o literă (nu poate fi doar cifre).';
}

    // categorie 
    if ($categorie_id === '') {
        $erori[] = 'Selectați o categorie.';
    } elseif (filter_var($categorie_id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false) {
        $erori[] = 'Categoria selectată este invalidă.';
    } else {
        $q = $pdo->prepare('SELECT COUNT(*) FROM categorii WHERE id = :id');
        $q->execute(['id' => $categorie_id]);
        if ((int) $q->fetchColumn() === 0) {
            $erori[] = 'Categoria selectată nu există.';
        }
    }

    // preț
    if ($pret === '') {
        $erori[] = 'Prețul este obligatoriu.';
    } elseif (filter_var($pret, FILTER_VALIDATE_FLOAT) === false) {
        $erori[] = 'Prețul trebuie să fie un număr.';
    } elseif ((float) $pret < 0) {
        $erori[] = 'Prețul nu poate fi negativ.';
    } elseif ((float) $pret > 99999999.99) {
        $erori[] = 'Prețul este prea mare.';
    }

    // stoc
    if ($stoc === '') {
        $erori[] = 'Stocul este obligatoriu.';
    } elseif (filter_var($stoc, FILTER_VALIDATE_INT) === false) {
        $erori[] = 'Stocul trebuie să fie un număr întreg.';
    } elseif ((int) $stoc < 0) {
        $erori[] = 'Stocul nu poate fi negativ.';
    }

    return [
        'erori' => $erori,
        'date'  => [
            'denumire'     => $denumire,
            'categorie_id' => $categorie_id,
            'pret'         => $erori ? $pret : number_format((float) $pret, 2, '.', ''),
            'stoc'         => $stoc
        ]
    ];
}