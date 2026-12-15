<?php
if (!isset($conn) || !($conn instanceof PDO)) {
    $komunikaty[] = "Nie utworzono połączenia PDO w zmiennej \$conn";
    if (str_contains($output, "Błąd połączenia")) {
        $komunikaty[] = "Połączenie się nie udało, sprawdź nazwę serwera, użytkownika, hasło i nazwę bazy";
    }
} else {
    $poprawne = true;
    // od PHP 8 ERRMODE_EXCEPTION jest domyślny, więc sprawdzamy, czy uczeń ustawił go w kodzie
    if (!str_contains(file_get_contents($rozw), 'ERRMODE_EXCEPTION')) {
        $poprawne = false;
        $komunikaty[] = "Nie ustawiono trybu błędów PDO::ERRMODE_EXCEPTION";
    }
    if (str_contains($output, "Błąd połączenia")) {
        $poprawne = false;
        $komunikaty[] = "Na wyjściu pojawił się błąd połączenia";
    }
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
