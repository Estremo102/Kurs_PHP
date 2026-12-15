<?php
    require_once __DIR__ . '/uruchom.php';
    $bledy = ['name' => 'Imię jest wymagane', 'email' => 'E-mail jest wymagany', 'powiat' => 'Powiat jest wymagany'];
    $dane = ['name' => 'Testowy', 'email' => 'test@example.com', 'comment' => 'Komentarz testowy', 'powiat' => 'tatrzanski'];
    if (trim(file_get_contents($rozw)) === '') {
        $komunikaty[] = "Brak rozwiązania";
    } else {
        $output_get = uruchom_formularz($rozw, [], 'GET');
        $dokument = new DOMDocument();
        @$dokument->loadHTML('<?xml encoding="utf-8"?>' . $output_get);
        $pole_email = false;
        foreach ($dokument->getElementsByTagName('form') as $form) {
            if (strtolower($form->getAttribute('method')) !== 'post') continue;
            foreach ($form->getElementsByTagName('input') as $input) {
                if ($input->getAttribute('name') === 'email') $pole_email = true;
            }
        }
        // puste pola: powiat nie jest wysyłany wcale, tak jak niezaznaczone radio
        $output_pusty = uruchom_formularz($rozw, ['name' => '', 'email' => '', 'comment' => ''], 'POST');
        $brak_bledu = array_filter($bledy, fn($blad) => strpos($output_pusty, $blad) === false);
        $output_pelny = uruchom_formularz($rozw, $dane, 'POST');
        $zbedny_blad = array_filter($bledy, fn($blad) => strpos($output_pelny, $blad) !== false);
        if (!$pole_email) {
            $komunikaty[] = "W formularzu (method=\"post\") brakuje pola name=\"email\"";
        } elseif (array_filter($bledy, fn($blad) => strpos($output_get, $blad) !== false)) {
            $komunikaty[] = "Komunikaty o wymaganych polach powinny pojawić się dopiero po wysłaniu formularza - sprawdź \$_SERVER[\"REQUEST_METHOD\"]";
        } elseif ($brak_bledu) {
            $komunikaty[] = "Po wysłaniu formularza bez pola " . array_key_first($brak_bledu) . " powinien zostać wyświetlony komunikat \"" . reset($brak_bledu) . "\". Otrzymano: " . htmlspecialchars($output_pusty);
        } elseif ($zbedny_blad) {
            $komunikaty[] = "Po wypełnieniu wszystkich pól nie powinien pojawić się komunikat \"" . reset($zbedny_blad) . "\"";
        } elseif (strpos($output_pelny, 'Imię: Testowy') === false || strpos($output_pelny, 'E-mail: test@example.com') === false) {
            $komunikaty[] = "Po wypełnieniu wszystkich pól (imię Testowy, e-mail test@example.com) powinny zostać wyświetlone napisy \"Imię: Testowy\" i \"E-mail: test@example.com\". Otrzymano: " . htmlspecialchars($output_pelny);
        } else {
            $poprawne = true;
        }
    }
    $komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
