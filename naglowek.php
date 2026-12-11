<?php
// naglowek.php - początek każdej strony
// $tytul ustawia strona, która dołącza ten plik (PRZED require)
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($tytul ?? "ElektroSerwis"); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="container my-3">
    <a href="katalog-filtr.php">Katalog</a> |
    <a href="zgloszenie.php">Zgłoś naprawę</a> |
    <a href="zgloszenia.php">Lista zgłoszeń</a> |
    <a href="ciasteczka.php">Ciasteczka</a> | 
    <a href="licznik.php">Licznik</a> |
    <a href="koszyk.php">Koszyk</a> | 
    <a href="wyloguj.php">Wyloguj</a>
</nav>
<main class="container">