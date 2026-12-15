<?php
require_once __DIR__ . '/zapytanie.php';
$wynik = wykonaj_zapytanie_ucznia($sql ?? null, $dbname ?? null, $servername ?? 'localhost', $username ?? 'root', $password ?? '', $rozw, $output);
$komunikaty = array_merge($komunikaty, $wynik['bledy']);
$poprawne = !$wynik['bledy'];
if ($poprawne) {
    if (count($wynik['wiersze']) != 1) {
        $poprawne = false;
        $komunikaty[] = "Zapytanie powinno zwracać jedną informację, a zwraca " . count($wynik['wiersze']) . " rekordów";
    } elseif (!wiersz_na_wyjsciu($wynik['wiersze'][0], $output)) {
        $poprawne = false;
        $komunikaty[] = "Na wyjściu brakuje wyniku zapytania: " . htmlspecialchars(implode(", ", array_map('strval', $wynik['wiersze'][0])));
    } else {
        // opisu nie da się ocenić automatycznie, sprawdzamy tylko, czy w ogóle jest
        $wartosci = implode('', array_map('strval', $wynik['wiersze'][0]));
        $tekst = trim(html_entity_decode(strip_tags($output)));
        $ma_komentarz = preg_match('#(//|/\*)#', file_get_contents($rozw));
        if (mb_strlen($tekst) - mb_strlen($wartosci) < 20 && !$ma_komentarz) {
            $poprawne = false;
            $komunikaty[] = "Opisz, w jakim miejscu projektu przyda się ta informacja (w tekście na stronie albo w komentarzu w kodzie)";
        }
    }
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
