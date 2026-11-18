<h3>GET vs POST</h3>
<p>Zarówno GET, jak i POST tworzą tablicę asocjacyjną przechowującą nazwy z formularza i przypisane do nich dane. Zarówno $_GET jak i $_POST to zmienne superglobalne, dostępne niezależnie od zakresu (scope).
`$_GET` to tablica zmiennych przekazanych do bieżącego skryptu za pośrednictwem parametrów w adresie URL (tzw. query parameters).
`$_POST` to tablica zmiennych przekazanych do bieżącego skryptu za pomocą metody HTTP POST.</p>
<p>Formularz wysłany metodą GET dopisuje swoje pola do adresu strony, np. po wpisaniu "kot" adres zmieni się na <code>szukaj.php?szukaj=kot</code>:</p>
<pre><code class="language-php">&lt;form action="szukaj.php" method="get"&gt;
Szukaj: &lt;input type="text" name="szukaj"&gt;
&lt;input type="submit" value="Szukaj"&gt;
&lt;/form&gt;
&lt;?php
if (isset($_GET["szukaj"])) {
    echo "Szukasz: " . $_GET["szukaj"];
}
?&gt;</code></pre>
<p>Dlatego metody GET nie używa się do przesyłania haseł i innych poufnych danych, za to adres z wynikiem można zapisać lub komuś wysłać.</p>
<p><span class="important">Zadanie: </span> Adres tej strony wygląda tak: <code>index.php?title=Obsługa+formularzy&amp;src=Obsluga_formularzy</code>. Utwórz formularz wysyłany metodą GET, z polem tekstowym o nazwie "title" i przyciskiem wysyłającym. Po wysłaniu formularza tytuł tematu ma zmienić się na tekst wpisany przez użytkownika.</p>
<p>Wskazówka: formularz GET wysyła tylko swoje pola, więc żeby nie zgubić tematu, dodaj ukryte pole <code>&lt;input type="hidden" name="src" value="Obsluga_formularzy"&gt;</code>. Formularz możesz wypróbować bezpośrednio w wyniku wyświetlonym po kliknięciu "Sprawdź zadanie".</p>
