<?php
    require_once __DIR__ . '/znajdz_temat.php';
    $wybrany_temat = znajdz_temat($_GET['temat'] ?? '');
    $src = $wybrany_temat['src'] ?? null;
    // title w adresie może nadpisać tytuł tematu (używa tego zadanie 2 z Obsługi formularzy)
    $title = $_GET['title'] ?? $wybrany_temat['title'] ?? 'Strona Główna';
    include __DIR__ . '\\head.php';
    if ($src) {
        include __DIR__ . '\\navbox.php';
    }
?>
<div class="content">
<?php
    include __DIR__ . '\\sidebar.php';
    if ($src) {
        echo '<main>';
        include __DIR__ . '\\temat.php';
        echo '</main>';
    } else {
        include __DIR__ . '\\home.php';
    }
?>
</div>
<?php include __DIR__ . '\\foot.php'; ?>