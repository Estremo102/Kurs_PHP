<?php
require_once __DIR__ . '/polacz.php';
if (!isset($dbname) || !is_string($dbname) || trim($dbname) === '') {
    $komunikaty[] = "Zapisz w zmiennej \$dbname nazwę bazy utworzonej w zadaniu 4";
} else {
    $test_pdo = polacz_testowo($servername ?? 'localhost', $username ?? 'root', $password ?? '');
    if (is_string($test_pdo)) {
        $komunikaty[] = $test_pdo;
    } else {
        $zapytanie = $test_pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?");
        $zapytanie->execute([$dbname]);
        if ($zapytanie->fetchColumn() == 0) {
            $komunikaty[] = "Nie znaleziono bazy " . htmlspecialchars($dbname) . ", wykonaj najpierw zadanie 4";
        } else {
            // na Windows MySQL zapisuje nazwy tabel małymi literami, więc porównujemy bez wielkości liter
            $zapytanie = $test_pdo->prepare("SELECT LOWER(COLUMN_NAME) AS nazwa, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH, EXTRA
                FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = ? AND LOWER(TABLE_NAME) = 'user'");
            $zapytanie->execute([$dbname]);
            $kolumny = [];
            foreach ($zapytanie->fetchAll(PDO::FETCH_ASSOC) as $kolumna) {
                $kolumny[$kolumna['nazwa']] = $kolumna;
            }
            if (!$kolumny) {
                $komunikaty[] = "Nie znaleziono tabeli User w bazie " . htmlspecialchars($dbname);
            } else {
                $poprawne = true;
                if (!isset($kolumny['id'])) {
                    $poprawne = false;
                    $komunikaty[] = "Brak kolumny ID";
                } else {
                    if ($kolumny['id']['DATA_TYPE'] !== 'int') {
                        $poprawne = false;
                        $komunikaty[] = "Kolumna ID powinna być typu INT";
                    }
                    if (!str_contains($kolumny['id']['EXTRA'], 'auto_increment')) {
                        $poprawne = false;
                        $komunikaty[] = "Kolumna ID powinna mieć AUTO_INCREMENT";
                    }
                }
                if (!isset($kolumny['login'])) {
                    $poprawne = false;
                    $komunikaty[] = "Brak kolumny login";
                } elseif ($kolumny['login']['DATA_TYPE'] !== 'varchar' || $kolumny['login']['CHARACTER_MAXIMUM_LENGTH'] != 20) {
                    $poprawne = false;
                    $komunikaty[] = "Kolumna login powinna być typu VARCHAR(20)";
                }
                if (!isset($kolumny['age'])) {
                    $poprawne = false;
                    $komunikaty[] = "Brak kolumny age";
                } elseif ($kolumny['age']['DATA_TYPE'] !== 'int') {
                    $poprawne = false;
                    $komunikaty[] = "Kolumna age powinna być typu INT";
                }
            }
        }
    }
    $test_pdo = null;
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
