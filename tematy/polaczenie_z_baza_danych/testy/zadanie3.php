<?php
if (!$conn_utworzone) {
    $komunikaty[] = "Nie można połączyć się z MySQL – uruchom MySQL w panelu XAMPP";
} elseif (!array_key_exists('conn', get_defined_vars())) {
    $komunikaty[] = "Zmienna \$conn została usunięta, zamiast tego przypisz jej wartość null";
} elseif ($conn !== null) {
    $komunikaty[] = "Połączenie w zmiennej \$conn nadal jest otwarte";
} else {
    $poprawne = true;
}
$komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
