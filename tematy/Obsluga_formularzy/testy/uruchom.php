<?php
// uruchamia rozwiązanie w osobnym procesie PHP z podanymi danymi formularza,
// dzięki temu można je wywołać wiele razy, nawet gdy deklaruje własne funkcje
if (!function_exists('uruchom_formularz')) {
    function uruchom_formularz($plik, $post = [], $metoda = 'GET', $self = null, $kod_po = '') {
        $self ??= '/Kurs_PHP/tematy/Obsluga_formularzy/rozwiazania/' . basename($plik);
        $skrypt = tempnam(sys_get_temp_dir(), 'zad');
        file_put_contents($skrypt, '<?php $_POST = ' . var_export($post, true) . ';'
            . ' $_SERVER["REQUEST_METHOD"] = ' . var_export($metoda, true) . ';'
            . ' $_SERVER["PHP_SELF"] = ' . var_export($self, true) . ';'
            . ' include ' . var_export($plik, true) . '; ' . $kod_po);
        exec('C:\\xampp\\php\\php.exe ' . escapeshellarg($skrypt), $linie);
        unlink($skrypt);
        return implode("\n", $linie);
    }
}
?>
