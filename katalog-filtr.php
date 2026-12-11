<?php

//import danych
require_once __DIR__.'/dane-start.php';
//import funkcji
require_once __DIR__.'/funkcje.php';

require_once __DIR__.'/naglowek.php';

//spodziewamy się, że dostaniemy tekst z <input name="filtr">, jeśli nie to ustawiamy pusty ciąg
//?? to nullcoalescing operator, zwraca wartość po lewej jeśli istnieje, w przeciwnym razie wartość po prawej
//czyli jeśli nie dostali wartości w $_GET['filtr'], to $filtr będzie pustym ciągiem
$filtr = $_GET['filtr'] ?? "";

//sprawdzamy czy dostaliśmy jakiś filtr
if ($filtr === "") 
{
    //jeżeli filtr jest pusty, to nie filtrujemy danych
    //$produkty bierze się z pliku dane_start.php
    $lista = $produkty;
}
else 
{
    //funkcja filtruje po kategorii
    $lista = filtrujPoKategorii($produkty, $filtr);
}

?>
<!-- method GET, puste action - dane trafiaja przez URL do tego samego pliku -->
<form method="get" action="">
    <label for="filtr">Filtruj po kategorii:</label>
    <select id="filtr" name="filtr">
        <option value="">Wszystkie</option>
        <option value="Podzespoły">Podzespoły</option>
        <option value="Peryferia">Peryferia</option>
        <option value="Akcesoria">Akcesoria</option>
    </select>
    <button type="submit">Filtruj</button>
</form>
<p>Znaleziono: <?php echo count($lista); ?> produktów</p>
<table>
    <tr>
        <th>Nazwa</th>
        <th>Cena</th>
        <th>Kategoria</th>
        <th>ID</th>
    </tr>
    <?php foreach($lista as $produkt): ?>
        <?php 
        echo '<tr>
            <td>' . $produkt['nazwa'] . '</td>
            <td>' . formatCena($produkt['cena']) . '</td>
            <td>' . $produkt['kategoria'] . '</td>
            <td>' . '<a href="koszyk.php?id=' . $produkt['id'] . '">Dodaj do koszyka</a>' . '</td>
        </tr>' 
        ?>
    <?php endforeach; ?>
</table>
<?php
require_once __DIR__.'/stopka.php';
?>