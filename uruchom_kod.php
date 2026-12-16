<?php
// uruchamia kod z piaskownicy na stronie głównej w osobnym procesie PHP
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/limit_czasu.php';

function odpowiedz($komunikaty, $output = '', $czas = null) {
    echo json_encode([
        'komunikaty' => $komunikaty,
        'output' => $output,
        'czas' => $czas
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$kod = $_POST['kod'] ?? '';
if (trim($kod) === '') {
    odpowiedz(['Brak kodu do uruchomienia']);
}

$tmp = tempnam(sys_get_temp_dir(), 'piaskownica');
$plik = "$tmp.php";
rename($tmp, $plik);
file_put_contents($plik, $kod);
// exit w odpowiedz() pomija bloki finally, dlatego plik usuwamy przy zamknięciu skryptu
register_shutdown_function(fn() => @unlink($plik));
// komunikaty PHP zawierają ścieżkę pliku tymczasowego, zastępujemy ją czytelną nazwą
$ukryjSciezke = fn($tekst) => str_replace($plik, 'kod', $tekst);

$lintCmd = "C:\\xampp\\php\\php.exe -d log_errors=0 -l \"$plik\" 2>&1";
exec($lintCmd, $lintLines, $lintExitCode);
if ($lintExitCode !== 0) {
    odpowiedz(['<span class="error">BŁĄD SKŁADNI:</span> ' . htmlspecialchars($ukryjSciezke(implode("\n", $lintLines)))]);
}

$runCmd = "C:\\xampp\\php\\php.exe -d log_errors=0 -d max_execution_time=" . LIMIT_CZASU . " \"$plik\" 2>&1";
$start = hrtime(true);
exec($runCmd, $lines, $exitCode);
$czas = (hrtime(true) - $start) / 1e6; // ms
$output = $ukryjSciezke(implode("\n", $lines));

if (str_contains($output, 'Maximum execution time')) {
    odpowiedz([KOMUNIKAT_LIMITU], '', $czas);
}

switch ($exitCode) {
    case 0:
        odpowiedz([], $output, $czas);
    case 255:
        odpowiedz(['<span class="error">BŁĄD KRYTYCZNY 255</span>'], $output, $czas);
    default:
        odpowiedz(["NIEZNANY BŁĄD $exitCode"], $output, $czas);
}
?>
