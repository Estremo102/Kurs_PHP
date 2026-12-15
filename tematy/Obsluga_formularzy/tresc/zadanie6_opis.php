<h3>Sprawdzanie e-maila i zachowanie wartości</h3>
<p>Wypełnione pole nie zawsze zawiera poprawne dane. Do sprawdzenia, czy tekst jest poprawnym adresem e-mail, służy funkcja <code>filter_var()</code> z filtrem <code>FILTER_VALIDATE_EMAIL</code> - zwraca false, gdy adres jest niepoprawny:</p>
<pre><code class="language-php">&lt;?php
$email = test_input($_POST["email"]);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $emailErr = "Niepoprawny format e-maila";
}
?&gt;</code></pre>
<p>Gdy formularz zawiera błąd, użytkownik nie powinien wpisywać wszystkiego od nowa. Wartości wysłane wcześniej można wstawić z powrotem do pól: do atrybutu <code>value</code> pól tekstowych, do środka znacznika textarea, a przy przyciskach radio dodać atrybut <code>checked</code> do zaznaczonej opcji:</p>
<pre><code class="language-php">Imię: &lt;input type="text" name="name" value="&lt;?php echo $name; ?&gt;"&gt;
Komentarz: &lt;textarea name="comment"&gt;&lt;?php echo $comment; ?&gt;&lt;/textarea&gt;
&lt;input type="radio" name="powiat" value="tatrzanski" &lt;?php if ($powiat == "tatrzanski") echo "checked"; ?&gt;&gt;Tatrzański</code></pre>
<p><span class="important">Zadanie: </span> Rozbuduj formularz z zadania 5. Jeśli e-mail został wpisany, ale ma niepoprawny format, wyświetl przy nim komunikat "Niepoprawny format e-maila". Po wysłaniu formularza wszystkie pola (name, email, comment, powiat) mają zachować wpisane wartości.</p>
<p>Aby przetestować formularz, otwórz swój plik bezpośrednio w przeglądarce: <a href="tematy/Obsluga_formularzy/rozwiazania/zadanie6.php" target="_blank">tematy/Obsluga_formularzy/rozwiazania/zadanie6.php</a></p>
