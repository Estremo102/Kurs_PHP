<?php
require_once __DIR__ . '/zapytanie.php';
$wynik = wykonaj_zapytanie_ucznia($sql ?? null, $dbname ?? null, $servername ?? 'localhost', $username ?? 'root', $password ?? '', $rozw, $output);
$komunikaty = array_merge($komunikaty, $wynik['bledy']);
$poprawne = !$wynik['bledy'];
if (!preg_match('/<ul\b/i', $output)) {
    $poprawne = false;
    $komunikaty[] = preg_match('/<ol\b/i', $output)
        ? "Użyto listy numerowanej &lt;ol&gt;, a zadanie wymaga listy nienumerowanej &lt;ul&gt;"
        : "Na wyjściu brakuje listy &lt;ul&gt;";
}
if ($poprawne) {
    $ile_li = preg_match_all('/<li\b/i', $output);
    if ($ile_li != count($wynik['wiersze'])) {
        $poprawne = false;
        $komunikaty[] = "Lista ma $ile_li elementów, a zapytanie zwraca " . count($wynik['wiersze']) . " rekordów";
    } elseif ($brak = brakujacy_wiersz($wynik['wiersze'], $output)) {
        $poprawne = false;
        $komunikaty[] = $brak;
    }
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
