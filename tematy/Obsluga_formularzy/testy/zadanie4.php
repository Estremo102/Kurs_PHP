<?php
    require_once __DIR__ . '/uruchom.php';
    // dane wejściowe => oczekiwany wynik test_input() i nazwa funkcji, której brakuje przy złym wyniku
    $proby = [
        ['  Jan  ', 'Jan', 'trim()'],
        ['Jan\\Kowalski', 'JanKowalski', 'stripslashes()'],
        ['<b>Jan</b>', '&lt;b&gt;Jan&lt;/b&gt;', 'htmlspecialchars()'],
    ];
    if (trim(file_get_contents($rozw)) === '') {
        $komunikaty[] = "Brak rozwiązania";
    } else {
        // wywołujemy test_input() w tym samym procesie co rozwiązanie, wynik oddzielamy znacznikiem
        $output_funkcji = uruchom_formularz($rozw, [], 'GET', null,
            'echo "\n@@WYNIK@@", function_exists("test_input") ? json_encode(array_map("test_input", ' . var_export(array_column($proby, 0), true) . ')) : "null";');
        $znacznik = strrpos($output_funkcji, '@@WYNIK@@');
        $wyniki = $znacznik === false ? null : json_decode(substr($output_funkcji, $znacznik + strlen('@@WYNIK@@')), true);
        $bledna = null;
        foreach ($proby as $k => [$wejscie, $oczekiwany, $funkcja]) {
            if (is_array($wyniki) && ($wyniki[$k] ?? null) !== $oczekiwany && !$bledna) $bledna = [$wejscie, $oczekiwany, $funkcja, $wyniki[$k] ?? null];
        }
        if (!is_array($wyniki)) {
            $komunikaty[] = "Nie znaleziono funkcji test_input()";
        } elseif ($bledna) {
            [$wejscie, $oczekiwany, $funkcja, $otrzymano] = $bledna;
            $komunikaty[] = "test_input(\"" . htmlspecialchars($wejscie) . "\") powinno zwrócić \"" . htmlspecialchars($oczekiwany) . "\", otrzymano \"" . htmlspecialchars((string)$otrzymano) . "\" - sprawdź $funkcja";
        } else {
            $output_post = uruchom_formularz($rozw, ['name' => '<b>Testowy</b>', 'comment' => '<i>Komentarz</i>', 'powiat' => 'tatrzanski'], 'POST');
            if (strpos($output_post, 'Imię: &lt;b&gt;Testowy&lt;/b&gt;') === false) {
                $komunikaty[] = "Po wysłaniu imienia &lt;b&gt;Testowy&lt;/b&gt; powinien zostać wyświetlony bezpieczny napis \"Imię: &amp;lt;b&amp;gt;Testowy&amp;lt;/b&amp;gt;\" - przepuść pole przez test_input(). Otrzymano: " . htmlspecialchars($output_post);
            } elseif (strpos($output_post, 'Komentarz: &lt;i&gt;Komentarz&lt;/i&gt;') === false) {
                $komunikaty[] = "Komentarz również należy przepuścić przez test_input() i wyświetlić jako \"Komentarz: {comment}\". Otrzymano: " . htmlspecialchars($output_post);
            } elseif (strpos($output_post, 'Powiat: tatrzanski') === false) {
                $komunikaty[] = "Po wysłaniu formularza brakuje napisu \"Powiat: tatrzanski\". Otrzymano: " . htmlspecialchars($output_post);
            } else {
                $poprawne = true;
            }
        }
    }
    $komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
