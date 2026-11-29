<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
verificaFormular();

$idprodus = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$idprodus || $idprodus < 1) {
    exit('ID-ul produsului este invalid.');
}

// DELETE: ștergem DOAR produsul cu ID-ul ales.
$cerere = $pdo->prepare('DELETE FROM produse WHERE id = :idprodus');
$cerere->execute(['idprodus' => $idprodus]);

$cerere = null;
$pdo = null;
header('Location: index.php?rezultat=sters');
exit;
?>