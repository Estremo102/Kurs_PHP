<h3>$_GET</h3>
<p>Kolejna lekcja będzie poruszać temat superglobalnych. Jedną z nich jest $_GET. Jest to tablica dająca dostęp do zmiennych przesyłanych przez link strony. Adres tej strony wygląda tak: <code>index.php?temat=Tablice_2</code>. Po znaku <code>?</code> znajdują się pary <code>nazwa=wartość</code> (kolejne pary oddziela się znakiem <code>&amp;</code>), a PHP umieszcza je w tablicy $_GET. Ten kurs odczytuje z linku <code>$_GET['temat']</code>, a następnie szuka tytułu lekcji w tablicy wszystkich tematów, podobnie jak poniższy kod:</p>
<pre><code class="language-php">$lista_tematow = [
    ['title' => 'Tablice', 'src' => 'Tablice'],
    ['title' => 'Tablice 2', 'src' => 'Tablice_2'],
];
$temat = $_GET['temat'] ?? '';
$tytul = 'Nieznany temat';
foreach ($lista_tematow as $t) {
    if ($t['src'] === $temat) {
        $tytul = $t['title'];
    }
}
echo "Temat z adresu: " . htmlspecialchars($temat) . "&lt;br&gt;";
echo "Tytuł lekcji: $tytul";</code></pre>
<pre><code><?php
    $lista_tematow = [
        ['title' => 'Tablice', 'src' => 'Tablice'],
        ['title' => 'Tablice 2', 'src' => 'Tablice_2'],
    ];
    $temat = $_GET['temat'] ?? '';
    $tytul = 'Nieznany temat';
    foreach ($lista_tematow as $t) {
        if ($t['src'] === $temat) {
            $tytul = $t['title'];
        }
    }
    echo "Temat z adresu: " . htmlspecialchars($temat) . "<br>";
    echo "Tytuł lekcji: $tytul";
?></code></pre>
<p>Zadanie: Dodaj do adresu strony nową zmienną, odczytaj i wyświetl przypisaną do niej wartość. Nie używaj nazw temat i title, bo są już zajęte przez kurs.</p>
