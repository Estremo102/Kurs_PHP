<?php
require_once __DIR__ . '/polacz.php';
$bazy_systemowe = ['mysql', 'information_schema', 'performance_schema', 'sys', 'phpmyadmin', 'test'];
if (!isset($dbname) || !is_string($dbname) || trim($dbname) === '') {
    $komunikaty[] = "Nie zapisano nazwy bazy danych w zmiennej \$dbname";
} elseif (in_array(strtolower($dbname), $bazy_systemowe)) {
    $komunikaty[] = "Baza " . htmlspecialchars($dbname) . " już istnieje w XAMPP, utwórz bazę o własnej nazwie";
} else {
    $test_pdo = polacz_testowo($servername ?? 'localhost', $username ?? 'root', $password ?? '');
    if (is_string($test_pdo)) {
        $komunikaty[] = $test_pdo;
    } else {
        $zapytanie = $test_pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?");
        $zapytanie->execute([$dbname]);
        if ($zapytanie->fetchColumn() > 0) {
            $poprawne = true;
            $komunikaty[] = "Baza " . htmlspecialchars($dbname) . " istnieje";
        } else {
            $komunikaty[] = "Nie znaleziono bazy danych " . htmlspecialchars($dbname);
        }
    }
    $test_pdo = null;
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
