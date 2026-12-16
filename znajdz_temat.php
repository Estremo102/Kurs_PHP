<?php
// zwraca temat z config/tematy.php (['title' => ..., 'src' => ...]) albo null, gdy takiego nie ma
function znajdz_temat($temat) {
    $tematy = include __DIR__ . '/config/tematy.php';
    foreach ($tematy as $grupa) {
        foreach ($grupa as $t) {
            if ($t['src'] === $temat) return $t;
        }
    }
    return null;
}
?>
