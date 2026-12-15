<?php
    require_once __DIR__ . '/uruchom.php';
    // ścieżka z dopisanym atakiem XSS - po zabezpieczeniu musi trafić do action jako zwykły tekst
    $atak = '/Kurs_PHP/tematy/Obsluga_formularzy/rozwiazania/zadanie3.php/"><script>alert(\'hacked\')</script>';
    $dane = ['name' => 'Testowy', 'comment' => 'Komentarz testowy', 'powiat' => 'tatrzanski'];
    if (trim(file_get_contents($rozw)) === '') {
        $komunikaty[] = "Brak rozwiązania";
    } else {
        $output_get = uruchom_formularz($rozw, [], 'GET', $atak);
        $dokument = new DOMDocument();
        @$dokument->loadHTML('<?xml encoding="utf-8"?>' . $output_get);
        $formularz = null;
        foreach ($dokument->getElementsByTagName('form') as $form) {
            if (strtolower($form->getAttribute('method')) === 'post') $formularz = $form;
        }
        $pole_name = $przycisk = false;
        $powiaty = [];
        if ($formularz) {
            $przycisk = $formularz->getElementsByTagName('button')->length > 0;
            foreach ($formularz->getElementsByTagName('input') as $input) {
                $typ = strtolower($input->getAttribute('type') ?: 'text');
                if ($input->getAttribute('name') === 'name' && $typ === 'text') $pole_name = true;
                if ($input->getAttribute('name') === 'powiat' && $typ === 'radio') $powiaty[] = $input->getAttribute('value');
                if ($typ === 'submit') $przycisk = true;
            }
            $pole_comment = false;
            foreach ($formularz->getElementsByTagName('textarea') as $textarea) {
                if ($textarea->getAttribute('name') === 'comment') $pole_comment = true;
            }
        }
        if (!$formularz) {
            $komunikaty[] = "Nie znaleziono formularza z method=\"post\"";
        } elseif (!$pole_name) {
            $komunikaty[] = "W formularzu brakuje pola tekstowego name=\"name\"";
        } elseif (!$pole_comment) {
            $komunikaty[] = "W formularzu brakuje pola textarea name=\"comment\"";
        } elseif (array_diff(['tatrzanski', 'nowotarski', 'inny'], $powiaty)) {
            $komunikaty[] = "W formularzu brakuje przycisków radio name=\"powiat\" o wartościach tatrzanski, nowotarski, inny";
        } elseif (!$przycisk) {
            $komunikaty[] = "W formularzu brakuje przycisku wysyłającego";
        } elseif ($dokument->getElementsByTagName('script')->length > 0 || $formularz->getAttribute('action') !== $atak) {
            $komunikaty[] = strpos($output_get, 'zadanie3.php') === false
                ? "Formularz powinien wysyłać dane do tego samego pliku - użyj \$_SERVER[\"PHP_SELF\"] w action"
                : "Atrybut action nie jest zabezpieczony przed atakiem XSS - użyj htmlspecialchars(\$_SERVER[\"PHP_SELF\"])";
        } elseif (strpos(str_replace($formularz->textContent, '', $dokument->textContent), 'Imię:') !== false) {
            $komunikaty[] = "Napisy \"Imię: ...\" itd. powinny pojawić się dopiero po wysłaniu formularza - sprawdź \$_SERVER[\"REQUEST_METHOD\"]";
        } else {
            $output_post = uruchom_formularz($rozw, $dane, 'POST');
            $brakujace = array_filter(["Imię: Testowy", "Komentarz: Komentarz testowy", "Powiat: tatrzanski"], fn($napis) => strpos($output_post, $napis) === false);
            if ($brakujace) {
                $komunikaty[] = "Po wysłaniu formularza (imię Testowy, komentarz \"Komentarz testowy\", powiat tatrzanski) brakuje napisu \"" . reset($brakujace) . "\". Otrzymano: " . htmlspecialchars($output_post);
            } else {
                $poprawne = true;
            }
        }
    }
    $komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
