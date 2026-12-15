<h3>Walidacja formularzy</h3>
<p>Danym z formularza nigdy nie należy ufać. Użytkownik może wpisać cokolwiek, także kod HTML lub JavaScript. Zanim zaczniemy sprawdzać dane, zbudujmy formularz, który wysyła dane do tego samego pliku, w którym się znajduje. Oprócz pól tekstowych formularz może zawierać pole wielowierszowe (textarea) i przyciski wyboru (radio), czyli przyciski z tą samą nazwą tworzą grupę, z której można wybrać tylko jedną opcję:</p>
<pre><code class="language-php">&lt;form method="post" action="&lt;?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?&gt;"&gt;
Imię: &lt;input type="text" name="name"&gt;&lt;br&gt;
Komentarz: &lt;textarea name="comment" rows="5" cols="40"&gt;&lt;/textarea&gt;&lt;br&gt;
Powiat:
&lt;input type="radio" name="powiat" value="tatrzanski"&gt;Tatrzański
&lt;input type="radio" name="powiat" value="nowotarski"&gt;Nowotarski
&lt;input type="radio" name="powiat" value="inny"&gt;Inny&lt;br&gt;
&lt;input type="submit" value="Wyślij"&gt;
&lt;/form&gt;</code></pre>
<p><code>$_SERVER["PHP_SELF"]</code> zawiera ścieżkę do aktualnie wykonywanego pliku, więc formularz wyśle dane sam do siebie. Nie wolno go jednak wypisywać bez <code>htmlspecialchars()</code> - ścieżkę można dopisać w adresie strony, np.:</p>
<pre><code class="language-html">formularz.php/"&gt;&lt;script&gt;alert('hacked')&lt;/script&gt;</code></pre>
<p>Bez zabezpieczenia znaczniki z adresu trafią do kodu strony i przeglądarka wykona skrypt (atak XSS - Cross-Site Scripting). <code>htmlspecialchars()</code> zamienia znaki specjalne na encje HTML (np. &lt; na &amp;lt;), więc zostaną wyświetlone jako tekst.</p>
<p>Żeby wiedzieć, czy formularz został wysłany, sprawdzamy metodę żądania:</p>
<pre><code class="language-php">&lt;?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
}
?&gt;</code></pre>
<p><span class="important">Zadanie: </span> Utwórz formularz wysyłany metodą POST do tego samego pliku (zabezpieczony <code>htmlspecialchars($_SERVER["PHP_SELF"])</code>) z polem tekstowym "name", polem textarea "comment", przyciskami radio "powiat" o wartościach tatrzanski, nowotarski, inny oraz przyciskiem wysyłającym. Po wysłaniu formularza wyświetl pod nim:</p>
<pre><code class="language-html">Imię: {name}
Komentarz: {comment}
Powiat: {powiat}</code></pre>
<p>Przed wysłaniem formularza te napisy nie powinny się pojawiać. Wynik zadania jest wyświetlany wewnątrz tej strony, więc wysłanie formularza stąd nie trafi do Twojego kodu - aby go przetestować, otwórz swój plik bezpośrednio w przeglądarce: <a href="tematy/Obsluga_formularzy/rozwiazania/zadanie3.php" target="_blank">tematy/Obsluga_formularzy/rozwiazania/zadanie3.php</a></p>
