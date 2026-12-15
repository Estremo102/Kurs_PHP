<?php
require_once __DIR__ . '/polacz.php';
if (!isset($dbname) || !is_string($dbname) || trim($dbname) === '') {
    $komunikaty[] = "Zapisz w zmiennej \$dbname nazwę bazy utworzonej w zadaniu 4";
} else {
    $test_pdo = polacz_testowo($servername ?? 'localhost', $username ?? 'root', $password ?? '');
    if (is_string($test_pdo)) {
        $komunikaty[] = $test_pdo;
    } else {
        $zapytanie = $test_pdo->prepare("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = ? AND LOWER(TABLE_NAME) = 'user'");
        $zapytanie->execute([$dbname]);
        $tabela = $zapytanie->fetchColumn();
        if ($tabela === false) {
            $komunikaty[] = "Nie znaleziono tabeli User w bazie " . htmlspecialchars($dbname) . ", wykonaj najpierw zadania 4 i 5";
        } else {
            $ile = $test_pdo->query("SELECT COUNT(*) FROM `" . str_replace('`', '``', $dbname) . "`.`$tabela`")->fetchColumn();
            if ($ile > 0) {
                $poprawne = true;
                $komunikaty[] = "Liczba rekordów w tabeli User: $ile";
            } else {
                $komunikaty[] = "Tabela User jest pusta, dodaj do niej dane";
            }
        }
    }
    $test_pdo = null;
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
