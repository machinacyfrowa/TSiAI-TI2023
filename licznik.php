<?php
require_once __DIR__.'/funkcje.php';

require_once __DIR__.'/naglowek.php';

//dostep do danych sesji odbywa sie przez zmienna $_SESSION

//jeżeli nie ma aktywnej zmiennej 'licznik' w sesji to ją inicjalizujemy
if (!isset($_SESSION['licznik'])) {
    $_SESSION['licznik'] = 0;
}
//zwiększamy licznik o 1 przy każdym odświeżeniu strony
$_SESSION['licznik']++;
//wyświetlamy informację o liczbie wyświetleń strony
echo "Wyświetliłeś tą stronę " . ($_SESSION['licznik'] ?? 0) . " razy.";



require_once __DIR__.'/stopka.php';
?>