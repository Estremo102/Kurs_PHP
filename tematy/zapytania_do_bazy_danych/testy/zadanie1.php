<?php
$poprawne = true;
if (!(isset($conn) && $conn instanceof PDO) && !str_contains($output, "Udało się nawiązać połączenie")) {
    $poprawne = false;
    $komunikaty[] = "Nie utworzono połączenia PDO w zmiennej \$conn";
}
// od PHP 8 ERRMODE_EXCEPTION jest domyślny, więc sprawdzamy, czy uczeń ustawił go w kodzie
if (!str_contains(file_get_contents($rozw), 'ERRMODE_EXCEPTION')) {
    $poprawne = false;
    $komunikaty[] = "Nie ustawiono trybu błędów PDO::ERRMODE_EXCEPTION";
}
if (str_contains($output, "Błąd połączenia")) {
    $poprawne = false;
    $komunikaty[] = "Na wyjściu pojawił się błąd połączenia, sprawdź dane logowania i nazwę bazy";
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
