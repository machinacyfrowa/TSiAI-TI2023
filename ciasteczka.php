<?php

require_once __DIR__.'/funkcje.php';

require_once __DIR__.'/naglowek.php';

//sprawdzamy czy ciasteczko z data ostatnich odwiedzin istnieje
if (isset($_COOKIE['ostatnia_wizyta'])) {
    //wypisujemy pobraną z ciasteczka date ostatniej wizyty
    echo "Ostatnia wizyta: " . e($_COOKIE['ostatnia_wizyta']);
} else {
    //informujemy użytkownika, że to jego pierwsza wizyta
    echo "To Twoja pierwsza wizyta na stronie.";
}

//ustawiamy ciasteczko z aktualną datą i czasem
//składnia: setcookie('nazwa', 'wartosc', czas_wygasniecia);
// 3600 sekund w godzinie
// 24 godziny w dobie
// 30 dni w miesiącu
setcookie('ostatnia_wizyta', date('Y-m-d H:i:s'), time() + 3600 * 24 * 30); // ważne 30 dni

require_once __DIR__.'/stopka.php';

?>