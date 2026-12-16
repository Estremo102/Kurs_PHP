<?php
// czy żądanie pochodzi z komputera, na którym działa serwer (localhost lub jego własne IP w sieci)
// REMOTE_ADDR pochodzi z połączenia, więc nie da się go podrobić nagłówkiem
// blokuje uruchamianie dowolnego kodu i nadpisywanie plików z innych komputerów w sali
function dostep_lokalny() {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    return in_array($ip, ['127.0.0.1', '::1'], true) || $ip === ($_SERVER['SERVER_ADDR'] ?? null);
}
?>
