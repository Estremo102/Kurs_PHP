<?php
require_once __DIR__ . '/../../polaczenie_z_baza_danych/testy/polacz.php';

// uczeń zamyka swoje połączenie, więc test łączy się sam i ponownie wykonuje jego zapytanie,
// zwraca pobrane wiersze i listę znalezionych problemów
if (!function_exists('wykonaj_zapytanie_ucznia')) {
    function wykonaj_zapytanie_ucznia($sql, $dbname, $host, $user, $haslo, $rozw, $output) {
        $bledy = [];
        if (!str_contains(file_get_contents($rozw), '->query(')) {
            $bledy[] = "Do wysłania zapytania użyj \$conn->query(\$sql)";
        }
        foreach (['Error:', 'Could not connect', 'Błąd', 'Brak rekordów'] as $tekst) {
            if (str_contains($output, $tekst)) {
                $bledy[] = "Na wyjściu pojawił się komunikat o błędzie lub braku rekordów";
                break;
            }
        }
        $bazy_systemowe = ['mysql', 'information_schema', 'performance_schema', 'sys', 'phpmyadmin', 'test'];
        if (!is_string($dbname) || trim($dbname) === '') {
            $bledy[] = "Zapisz nazwę bazy danych swojego projektu w zmiennej \$dbname";
            return ['wiersze' => [], 'bledy' => $bledy];
        }
        if (in_array(strtolower($dbname), $bazy_systemowe)) {
            $bledy[] = "Baza " . htmlspecialchars($dbname) . " jest bazą XAMPP, użyj bazy danych swojego projektu";
            return ['wiersze' => [], 'bledy' => $bledy];
        }
        if (!is_string($sql) || trim($sql) === '') {
            $bledy[] = "Zapisz treść zapytania w zmiennej \$sql";
            return ['wiersze' => [], 'bledy' => $bledy];
        }
        // powtarzamy tylko odczyt, żeby nie dodawać ani nie usuwać danych drugi raz
        if (!preg_match('/^\s*SELECT\b/i', $sql)) {
            $bledy[] = "Zapytanie w \$sql powinno być zapytaniem SELECT";
            return ['wiersze' => [], 'bledy' => $bledy];
        }
        $pdo = polacz_testowo($host, $user, $haslo, $dbname);
        if (is_string($pdo)) {
            $bledy[] = $pdo;
            return ['wiersze' => [], 'bledy' => $bledy];
        }
        try {
            $wiersze = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $bledy[] = "Błąd w zapytaniu " . htmlspecialchars($sql) . ": " . htmlspecialchars($e->getMessage());
            return ['wiersze' => [], 'bledy' => $bledy];
        }
        if (!$wiersze) {
            $bledy[] = "Zapytanie nie zwraca żadnych rekordów, dodaj dane do tabeli albo zmień zapytanie";
        }
        return ['wiersze' => $wiersze, 'bledy' => $bledy];
    }
}

// czy na wyjściu widać którąś z wartości wiersza, liczby mogą być zaokrąglone
if (!function_exists('wiersz_na_wyjsciu')) {
    function wiersz_na_wyjsciu($wiersz, $output) {
        $tekst = html_entity_decode(strip_tags($output));
        $puste = true;
        foreach ($wiersz as $wartosc) {
            if ($wartosc === null || trim((string)$wartosc) === '') {
                continue;
            }
            $puste = false;
            $warianty = [(string)$wartosc];
            if (is_numeric($wartosc)) {
                for ($miejsca = 0; $miejsca <= 2; $miejsca++) {
                    $zaokraglona = (string)round((float)$wartosc, $miejsca);
                    $warianty[] = $zaokraglona;
                    $warianty[] = str_replace('.', ',', $zaokraglona);
                }
            }
            foreach ($warianty as $wariant) {
                if (str_contains($tekst, $wariant)) {
                    return true;
                }
            }
        }
        return $puste;
    }
}

// sprawdza, czy wszystkie wiersze są na wyjściu, zwraca komunikat albo null
if (!function_exists('brakujacy_wiersz')) {
    function brakujacy_wiersz($wiersze, $output) {
        foreach ($wiersze as $nr => $wiersz) {
            if (!wiersz_na_wyjsciu($wiersz, $output)) {
                return "Na wyjściu brakuje rekordu nr " . ($nr + 1) . ": " . htmlspecialchars(implode(", ", array_map('strval', $wiersz)));
            }
        }
        return null;
    }
}
?>
