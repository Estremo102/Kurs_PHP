<?php
header('Content-Type: application/json; charset=utf-8');

$index = intval($_GET['i'] ?? 0);
require_once __DIR__ . '/znajdz_temat.php';
$wybrany_temat = znajdz_temat($_GET['temat'] ?? '');
if (!$wybrany_temat) {
    echo json_encode([
        'poprawne' => false,
        'komunikaty' => ["Nieznany temat"],
        'output' => ''
    ], JSON_UNESCAPED_UNICODE);
    exit;
}
$src = $wybrany_temat['src'];

require_once __DIR__ . '/limit_czasu.php';
set_time_limit(LIMIT_CZASU);
// po przekroczeniu limitu PHP kończy skrypt błędem krytycznym, zamieniamy go na wynik testu
register_shutdown_function(function () {
    $blad = error_get_last();
    if ($blad && str_contains($blad['message'], 'Maximum execution time')) {
        while (ob_get_level()) ob_end_clean();
        echo json_encode([
            'poprawne' => false,
            'komunikaty' => [KOMUNIKAT_LIMITU],
            'output' => '',
            'czas' => LIMIT_CZASU * 1000
        ], JSON_UNESCAPED_UNICODE);
    }
});

$base = __DIR__ . "/tematy/$src";

$dane = "$base/dane/zadanie{$index}.php";
if (file_exists($dane)) {
    include $dane;
}

ob_start();
$rozw = "$base/rozwiazania/zadanie{$index}.php";
// start pomiaru w stałej, żeby kod ucznia (ten sam zakres zmiennych) nie mógł go nadpisać
define('START_KODU', hrtime(true));
if (file_exists($rozw)) {
    include $rozw;
}
$czas_wykonania_kodu = (hrtime(true) - START_KODU) / 1e6; // ms
$output = ob_get_clean();
// dane z formularza zadania służą tylko do wyświetlenia wyniku, testy dostają czyste $_POST
$_POST = [];
$_SERVER['REQUEST_METHOD'] = 'GET';

$test = "$base/testy/zadanie{$index}.php";
if (!file_exists($test)) {
    echo json_encode([
        'poprawne' => false,
        'komunikaty' => ["Brak pliku testowego"],
        'output' => $output,
        'czas' => $czas_wykonania_kodu
    ]);
    exit;
}

$poprawne = false;
$komunikaty = [];
ob_start();
include $test;
$wynikTestu = ob_get_clean();
$wynik = [
    'poprawne' => $poprawne,
    'komunikaty' => $komunikaty,
    'output' => $output,
    'czas' => $czas_wykonania_kodu
];

echo json_encode($wynik, JSON_UNESCAPED_UNICODE);
?>
