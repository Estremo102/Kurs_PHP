<h3>Pola wymagane</h3>
<p>Niektóre pola formularza muszą zostać wypełnione. Po wysłaniu formularza sprawdzamy je funkcją <code>empty()</code> - jeśli pole jest puste, zapisujemy komunikat błędu w osobnej zmiennej i wyświetlamy go obok pola. Pole radio, którego nikt nie zaznaczył, w ogóle nie trafia do <code>$_POST</code>, a <code>empty()</code> poradzi sobie także z takim przypadkiem.</p>
<pre><code class="language-php">&lt;?php
$nameErr = "";
$name = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (empty($_POST["name"])) {
        $nameErr = "Imię jest wymagane";
    } else {
        $name = test_input($_POST["name"]);
    }
}
?&gt;
Imię: &lt;input type="text" name="name"&gt;
&lt;span class="error"&gt;* &lt;?php echo $nameErr; ?&gt;&lt;/span&gt;</code></pre>
<p><span class="important">Zadanie: </span> Rozbuduj formularz z zadania 4 o pole tekstowe "email". Pola name, email i powiat są wymagane, a comment jest opcjonalne. Jeśli wymagane pole jest puste, po wysłaniu formularza wyświetl przy nim odpowiedni komunikat:</p>
<pre><code class="language-html">Imię jest wymagane
E-mail jest wymagany
Powiat jest wymagany</code></pre>
<p>Komunikaty mają pojawić się dopiero po wysłaniu formularza. Gdy wszystkie wymagane pola są wypełnione, wyświetl pod formularzem "Imię: {name}", "E-mail: {email}", "Komentarz: {comment}" i "Powiat: {powiat}". Pamiętaj o funkcji test_input().</p>
<p>Aby przetestować formularz, otwórz swój plik bezpośrednio w przeglądarce: <a href="tematy/Obsluga_formularzy/rozwiazania/zadanie5.php" target="_blank">tematy/Obsluga_formularzy/rozwiazania/zadanie5.php</a></p>
