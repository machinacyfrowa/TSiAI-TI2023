<?php
require_once __DIR__.'/dane-start.php';
require_once __DIR__.'/funkcje.php';
require_once __DIR__.'/naglowek.php';
//jeżeli nie ma w sesji koszyka, tworzymy pusty
if (!isset($_SESSION['koszyk'])) {
    $_SESSION['koszyk'] = [];
}
//sprawdzamy czy dostaliśmy id produktu do dodania do koszyka
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    //szukamy produkt o podanym id w danych startowych
    foreach ($produkty as $produkt) {
        if ($produkt['id'] == $id) {
            //dodajemy produkt do koszyka
            $_SESSION['koszyk'][] = $produkt['nazwa'];
            break;
        }
    }
}
//wyświetlamy zawartość koszyka
echo "<h2>Twój koszyk</h2>";
if (empty($_SESSION['koszyk'])) {
    echo "<p>Twój koszyk jest pusty.</p>";
} else {
    echo "<ul>";
    foreach ($_SESSION['koszyk'] as $produkt) {
        echo "<li>" . e($produkt) . "</li>";
    }
    echo "</ul>";
}

require_once __DIR__.'/stopka.php';

?>