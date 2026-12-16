<?php
    require_once __DIR__ . '/uruchom.php';
    $blad_email = 'Niepoprawny format e-maila';
    $dane = ['name' => 'Testowy', 'email' => 'test@example.com', 'comment' => 'Komentarz testowy', 'powiat' => 'inny'];
    if (trim(file_get_contents($rozw)) === '') {
        $komunikaty[] = "Brak rozwiązania";
    } else {
        $output_zly = uruchom_formularz($rozw, ['email' => 'zly-adres'] + $dane, 'POST');
        $output_dobry = uruchom_formularz($rozw, $dane, 'POST');
        // odczytujemy wartości, które formularz pokazuje po wysłaniu
        $dokument = new DOMDocument();
        @$dokument->loadHTML('<?xml encoding="utf-8"?>' . $output_dobry);
        $wartosci = ['name' => null, 'email' => null, 'comment' => null];
        $zaznaczone = [];
        foreach ($dokument->getElementsByTagName('input') as $input) {
            $nazwa = $input->getAttribute('name');
            if (strtolower($input->getAttribute('type')) === 'radio') {
                if ($nazwa === 'powiat' && $input->hasAttribute('checked')) $zaznaczone[] = $input->getAttribute('value');
            } elseif (array_key_exists($nazwa, $wartosci)) {
                $wartosci[$nazwa] = $input->getAttribute('value');
            }
        }
        foreach ($dokument->getElementsByTagName('textarea') as $textarea) {
            if ($textarea->getAttribute('name') === 'comment') $wartosci['comment'] = trim($textarea->textContent);
        }
        $niezachowane = array_filter(array_keys($wartosci), fn($pole) => $wartosci[$pole] !== $dane[$pole]);
        if (strpos($output_zly, $blad_email) === false) {
            $komunikaty[] = "Po wysłaniu e-maila \"zly-adres\" powinien zostać wyświetlony komunikat \"$blad_email\" - użyj filter_var() z FILTER_VALIDATE_EMAIL";
        } elseif (strpos($output_dobry, $blad_email) !== false) {
            $komunikaty[] = "Dla poprawnego adresu test@example.com nie powinien pojawić się komunikat \"$blad_email\"";
        } elseif ($niezachowane) {
            $pole = reset($niezachowane);
            $komunikaty[] = "Po wysłaniu formularza pole $pole powinno zachować wartość \"{$dane[$pole]}\", a ma \"" . htmlspecialchars((string)$wartosci[$pole]) . "\"";
        } elseif ($zaznaczone !== ['inny']) {
            $komunikaty[] = "Po wysłaniu formularza z powiatem \"inny\" powinien być zaznaczony (checked) tylko przycisk radio o wartości inny";
        } else {
            $poprawne = true;
        }
    }
    $komunikaty[] = $poprawne ? 'Zadanie wykonane' : 'Zadanie niewykonane';
?>
