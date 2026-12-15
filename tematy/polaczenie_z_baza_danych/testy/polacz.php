<?php
// otwiera osobne połączenie testowe, żeby sprawdzić faktyczny stan serwera MySQL,
// zwraca obiekt PDO albo komunikat błędu
if (!function_exists('polacz_testowo')) {
    function polacz_testowo($host, $user, $haslo, $baza = null) {
        if (!extension_loaded('pdo_mysql')) {
            return "Brak rozszerzenia pdo_mysql w PHP";
        }
        $dsn = "mysql:host=$host" . ($baza !== null ? ";dbname=$baza" : "");
        try {
            $pdo = new PDO($dsn, $user, $haslo);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            return "Nie można połączyć się z MySQL – uruchom MySQL w panelu XAMPP. Błąd: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>
