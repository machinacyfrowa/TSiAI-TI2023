<?php
require_once __DIR__.'/funkcje.php';

require_once __DIR__.'/naglowek.php';

//ważne: żeby zniszczyć sesję, musi najpierw byc aktywna (po require_once 'funkcje.php')

session_destroy(); //niszczy wszystkie dane sesji
echo "Zostałeś wylogowany.";
require_once __DIR__.'/stopka.php';
?>