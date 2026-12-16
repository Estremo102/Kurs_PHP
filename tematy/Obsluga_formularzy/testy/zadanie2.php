<?php
    $dokument = new DOMDocument();
    @$dokument->loadHTML('<?xml encoding="utf-8"?>' . $output);
    $formularz = null;
    foreach ($dokument->getElementsByTagName('form') as $form) {
        if (strtolower($form->getAttribute('method')) === 'get') $formularz = $form;
    }
    if (trim(file_get_contents($rozw)) === '') {
        $komunikaty[] = "Brak rozwiązania";
    } elseif (!$formularz) {
        $komunikaty[] = "Nie znaleziono formularza z method=\"get\"";
    } else {
        $pole_title = false;
        $pole_temat = false;
        $przycisk = $formularz->getElementsByTagName('button')->length > 0;
        $pola = array_merge(iterator_to_array($formularz->getElementsByTagName('input')), iterator_to_array($formularz->getElementsByTagName('textarea')));
        foreach ($pola as $pole) {
            $typ = strtolower($pole->getAttribute('type'));
            if ($pole->getAttribute('name') === 'title' && $typ !== 'hidden') $pole_title = true;
            if ($pole->getAttribute('name') === 'temat' && $pole->getAttribute('value') === 'Obsluga_formularzy') $pole_temat = true;
            if ($typ === 'submit') $przycisk = true;
        }
        // formularz musi wysyłać dane na stronę kursu: pusty action, sam ?... albo index.php
        $sciezka = (string)parse_url($formularz->getAttribute('action'), PHP_URL_PATH);
        $action_ok = $sciezka === '' || basename($sciezka) === 'index.php';
        if (!$pole_title) {
            $komunikaty[] = "W formularzu brakuje pola tekstowego name=\"title\"";
        } elseif (!$pole_temat) {
            $komunikaty[] = "W formularzu brakuje pola name=\"temat\" o wartości Obsluga_formularzy, np. &lt;input type=\"hidden\" name=\"temat\" value=\"Obsluga_formularzy\"&gt;";
        } elseif (!$przycisk) {
            $komunikaty[] = "W formularzu brakuje przycisku wysyłającego";
        } elseif (!$action_ok) {
            $komunikaty[] = "Formularz powinien wysyłać dane na stronę kursu (index.php) - zostaw action puste albo ustaw action=\"index.php\"";
        } else {
            $poprawne = true;
        }
    }
    $komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
