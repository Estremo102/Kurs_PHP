<?php header('Content-type: text/html; charset=utf-8'); ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php 
            $title = isset($title) ? $title : ucfirst(explode('.', basename($_SERVER['PHP_SELF']))[0]);
            $title = $title == 'Index' ? 'Strona Główna' : $title;
            $title = str_replace("_", " ", $title);
            echo $title;
            ?>
    </title>
    <script>
        // ustawienia okna wyniku ze strony głównej, stosowane przed renderowaniem, żeby nie migało
        try {
            if (localStorage.getItem('lamanieLinii') === 'true') document.documentElement.classList.add('lamanie-linii');
            // maksymalna wysokość okna wyniku w vh, 'none' gdy ograniczenie wyłączone
            const ograniczenie = localStorage.getItem('ograniczWysokoscWyniku') !== 'false';
            const wysokosc = Number(localStorage.getItem('wysokoscWyniku')) || 100;
            document.documentElement.style.setProperty('--wynik-max-wysokosc', ograniczenie ? `${wysokosc}vh` : 'none');
        } catch (e) {}
    </script>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="prism.css">
    <script src="script.js" defer></script>
    <script src="prism.js" defer></script>
    <link rel="shortcut icon" href="images/PHP-logo.svg" type="image/x-icon">
</head>
<body>
    <header>
        <a href="index.php"><img src="images/PHP-logo.svg"></a> <h1> <?php echo "Kurs PHP - $title"; ?> </h1>
    </header>