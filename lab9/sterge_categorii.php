<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: categorii.php');
    exit;
}
verificaFormular();

$idcategorie = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$idcategorie || $idcategorie < 1) {
    exit('ID-ul categoriei este invalid.');
}

// verificăm dacă categoria conține produse
$verificare = $pdo->prepare('SELECT COUNT(*) FROM produse WHERE categorie_id = :id');
$verificare->execute(['id' => $idcategorie]);
$numarProduse = (int) $verificare->fetchColumn();

if ($numarProduse > 0) {
    redirectEroare(
        ['Categoria nu poate fi ștearsă: conține ' . $numarProduse .
         ' produs(e). Mută sau șterge mai întâi produsele.'],
        'categorii.php'
    );
}

// DELETE: ștergem DOAR categoria cu ID-ul ales (este goală).
$cerere = $pdo->prepare('DELETE FROM categorii WHERE id = :id');
$cerere->execute(['id' => $idcategorie]);

$cerere = null;
$pdo = null;
header('Location: categorii.php?rezultat=sters');
exit;
?>