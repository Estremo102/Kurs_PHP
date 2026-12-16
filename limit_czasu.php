<?php
// limit czasu wykonania kodu zadania w sekundach, ustawiany na stronie głównej (domyślnie 5)
if (!defined('LIMIT_CZASU')) {
    define('LIMIT_CZASU', min(max(intval($_GET['limit'] ?? 5), 1), 60));
    define('KOMUNIKAT_LIMITU', 'Przekroczono dozwolony czas wykonania (' . LIMIT_CZASU . ' s) - sprawdź, czy w kodzie nie ma pętli nieskończonej');
}
?>
