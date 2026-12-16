<?php
require_once __DIR__ . '/znajdz_temat.php';
$wybrany_temat = znajdz_temat($_GET['temat'] ?? '');
if (!$wybrany_temat) {
    echo "Nieznany temat";
    exit;
}
$src = $wybrany_temat['src'];
$i   = intval($_GET['i']); 
$base = __DIR__ . "/tematy/$src";
$file = "$base/rozwiazania/zadanie{$i}.php";

echo '<pre class="language-php"><code>';
if (!file_exists($file)) {
    echo "Plik nie istnieje: $file";
    exit;
}
echo htmlspecialchars(file_get_contents($file));
echo '</code></pre>';
?>