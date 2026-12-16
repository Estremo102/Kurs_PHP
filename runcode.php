<?php
require_once __DIR__ . '/znajdz_temat.php';
$wybrany_temat = znajdz_temat($_GET['temat'] ?? '');
if (!$wybrany_temat) {
    echo "Nieznany temat";
    exit;
}
$src = $wybrany_temat['src'];
require_once __DIR__ . '/limit_czasu.php';
$i   = intval($_GET['i']); 
$base = __DIR__ . "/tematy/$src";
$solutionFile = "$base/rozwiazania/zadanie{$i}.php";
// kod z edytora tylko na czas uruchomienia, o nadpisaniu pliku decyduje test_runner.php
require_once __DIR__ . '/kod_z_edytora.php';
if (!podmien_rozwiazanie($solutionFile, fn() => false)) {
    echo '<span class="error">Uruchamianie kodu z edytora działa tylko na komputerze, na którym uruchomiony jest kurs (localhost)</span>';
    exit;
}
if (!file_exists($solutionFile)) {
    echo "Plik nie istnieje: $solutionFile";
    exit;
}
$lintCmd = "C:\\xampp\\php\\php.exe -l \"$solutionFile\" 2>&1";
exec($lintCmd, $lintLines, $lintExitCode);
$lintOutput = implode("\n", $lintLines);

if ($lintExitCode !== 0) {
    echo "<span class=\"error\">BŁĄD SKŁADNI:</span> " . $lintOutput;
    exit;
}

$runCmd = "C:\\xampp\\php\\php.exe -d max_execution_time=" . LIMIT_CZASU . " \"$solutionFile\" 2>&1";
exec($runCmd, $lines, $exitCode);
$output = implode("\n", $lines);

if (str_contains($output, 'Maximum execution time')) {
    echo "<span class=\"error\">" . KOMUNIKAT_LIMITU . "</span>";
    exit;
}

switch ($exitCode) {
    case 0:
        echo $output;
        break;
    case 255:
        echo "<span class=\"error\">BŁĄD KRYTYCZNY 255:</span> " . $output;
        break;
    default:
        echo "NIEZNANY BŁĄD $exitCode: " . $output;
        break;
}
?>