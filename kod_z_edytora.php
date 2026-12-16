<?php
// podmienia plik rozwiązania kodem z edytora w przeglądarce na czas sprawdzania zadania,
// dzięki temu testy widzą kod pod prawdziwą ścieżką (file_get_contents($rozw), __DIR__, action formularza)
// $czyZostawic() wywoływane przy zamknięciu skryptu decyduje, czy kod z edytora zostaje w pliku
// zwraca false, gdy kod z edytora przyszedł spoza komputera z serwerem - wtedy plik nie jest ruszany
require_once __DIR__ . '/dostep_lokalny.php';

function podmien_rozwiazanie($plik, callable $czyZostawic) {
    $kopia = "$plik.kopia";
    // kopia pozostała po przerwanym sprawdzaniu - najpierw przywracamy oryginał
    if (is_file($kopia)) {
        rename($kopia, $plik);
    }
    if (!isset($_POST['__kod_edytora'])) {
        return true;
    }

    $kod = $_POST['__kod_edytora'];
    unset($_POST['__kod_edytora'], $_REQUEST['__kod_edytora']);
    if (!dostep_lokalny()) {
        return false;
    }
    // kod wysyłany jest POST-em, ale bez danych z formularza zadania rozwiązanie ma działać jak przy zwykłym GET
    if (!isset($_GET['formularz'])) {
        $_POST = [];
        $_SERVER['REQUEST_METHOD'] = 'GET';
    }

    $istnial = is_file($plik);
    if ($istnial) {
        copy($plik, $kopia);
    }
    file_put_contents($plik, $kod);
    odswiez_opcache($plik);

    register_shutdown_function(function () use ($plik, $kopia, $istnial, $czyZostawic) {
        if ($czyZostawic()) {
            @unlink($kopia);
        } elseif ($istnial) {
            rename($kopia, $plik);
        } else {
            @unlink($plik);
        }
        odswiez_opcache($plik);
    });
    return true;
}

function odswiez_opcache($plik) {
    clearstatcache(true, $plik);
    if (function_exists('opcache_invalidate')) {
        opcache_invalidate($plik, true);
    }
}
?>
