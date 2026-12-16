<?php
// dołączany przed kodem z piaskownicy (auto_prepend_file), mierzy sam czas wykonania kodu bez startu procesu PHP
// zmienne w domknięciu, żeby kod ucznia nie mógł ich nadpisać
(function () {
    $plikCzasu = $_SERVER['SCRIPT_FILENAME'] . '.czas';
    $start = hrtime(true);
    register_shutdown_function(function () use ($plikCzasu, $start) {
        file_put_contents($plikCzasu, (hrtime(true) - $start) / 1e6); // ms
    });
})();
