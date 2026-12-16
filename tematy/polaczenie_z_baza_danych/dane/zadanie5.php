<?php
// przed sprawdzeniem zadania 5 uruchamiamy zadanie 4, które od nowa tworzy bazę,
// dzięki temu tabelę User można tworzyć przy każdym sprawdzeniu
(function ($plik) {
    if (!file_exists($plik)) return;
    ob_start();
    try {
        include $plik;
    } catch (Throwable $e) {
    }
    ob_end_clean();
})(__DIR__ . '/../rozwiazania/zadanie4.php');
?>
