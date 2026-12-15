<?php
require_once __DIR__ . '/zapytanie.php';
$wynik = wykonaj_zapytanie_ucznia($sql ?? null, $dbname ?? null, $servername ?? 'localhost', $username ?? 'root', $password ?? '', $rozw, $output);
$komunikaty = array_merge($komunikaty, $wynik['bledy']);
$poprawne = !$wynik['bledy'];
if (!preg_match('/<table\b/i', $output)) {
    $poprawne = false;
    $komunikaty[] = "Na wyjściu brakuje tabeli &lt;table&gt;";
} elseif (!preg_match('/<th\b/i', $output)) {
    $poprawne = false;
    $komunikaty[] = "Tabela powinna mieć wiersz nagłówka z komórkami &lt;th&gt;";
}
if ($poprawne) {
    // liczymy tylko wiersze z danymi, czyli te z komórkami <td>
    $wiersze_tabeli = array_filter(array_slice(preg_split('/<tr\b/i', $output), 1), fn($w) => preg_match('/<td\b/i', $w));
    if (count($wiersze_tabeli) != count($wynik['wiersze'])) {
        $poprawne = false;
        $komunikaty[] = "Tabela ma " . count($wiersze_tabeli) . " wierszy z danymi, a zapytanie zwraca " . count($wynik['wiersze']) . " rekordów";
    } elseif ($brak = brakujacy_wiersz($wynik['wiersze'], $output)) {
        $poprawne = false;
        $komunikaty[] = $brak;
    }
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
