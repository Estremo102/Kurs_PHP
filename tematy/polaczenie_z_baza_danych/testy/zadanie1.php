<?php
require_once __DIR__ . '/polacz.php';
$test_pdo = polacz_testowo('localhost', 'root', '');
if (is_string($test_pdo)) {
    $komunikaty[] = $test_pdo;
} else {
    $poprawne = true;
    $komunikaty[] = "Serwer MySQL działa, wersja: " . htmlspecialchars($test_pdo->query("SELECT VERSION()")->fetchColumn());
}
$test_pdo = null;
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
