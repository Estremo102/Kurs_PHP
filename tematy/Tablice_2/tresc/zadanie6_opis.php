<h3>$_GET</h3>
<p>Kolejna lekcja będzie poruszać temat superglobalnych. Jedną z nich jest $_GET. Jest to tablica dająca dostęp do zmiennych przesyłanych przez link strony. Adres tej strony wygląda na przykład tak: <code>index.php?title=Tablice 2&amp;src=Tablice_2</code>. Po znaku <code>?</code> znajdują się pary <code>nazwa=wartość</code> rozdzielone znakiem <code>&amp;</code>, a PHP umieszcza je w tablicy $_GET. Poniższy kod to fragment pliku index.php tego kursu, który odczytuje z linku temat bieżącej lekcji i katalog z jej zadaniami.</p>
<pre><code class="language-php">$title = $_GET['title'] ?? 'Strona Główna';
$src = $_GET['src'] ?? null;
echo "Temat: $title&lt;br&gt;";
echo "Katalog z zadaniami: $src";</code></pre>
<pre><code><?php
    // osobne nazwy zmiennych, żeby nie nadpisać $title i $src używanych przez kurs
    $tytul = $_GET['title'] ?? 'Strona Główna';
    $katalog = $_GET['src'] ?? null;
    echo "Temat: " . htmlspecialchars($tytul) . "<br>";
    echo "Katalog z zadaniami: " . htmlspecialchars($katalog);
?></code></pre>
<p>Zadanie: Dodaj do adresu strony nową zmienną, odczytaj i wyświetl przypisaną do niej wartość. Nie używaj nazw title i src, bo są już zajęte przez kurs.</p>
