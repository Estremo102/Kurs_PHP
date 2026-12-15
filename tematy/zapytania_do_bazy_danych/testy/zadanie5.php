<?php
require_once __DIR__ . '/zapytanie.php';
$wynik = wykonaj_zapytanie_ucznia($sql ?? null, $dbname ?? null, $servername ?? 'localhost', $username ?? 'root', $password ?? '', $rozw, $output);
$komunikaty = array_merge($komunikaty, $wynik['bledy']);
$poprawne = !$wynik['bledy'];
if ($poprawne && ($brak = brakujacy_wiersz($wynik['wiersze'], $output))) {
    $poprawne = false;
    $komunikaty[] = $brak;
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
