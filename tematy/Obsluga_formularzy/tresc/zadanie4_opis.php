<h3>Oczyszczanie danych - test_input()</h3>
<p>Zabezpieczenie atrybutu action to nie wszystko - dane wpisane w pola formularza też mogą zawierać kod HTML lub JavaScript, który po wyświetleniu wykona się na stronie. Dlatego każde pole przed użyciem przepuszcza się przez kilka funkcji:</p>
<ul>
<li><code>trim()</code> - usuwa zbędne znaki z początku i końca tekstu (spacje, tabulatory, znaki nowej linii),</li>
<li><code>stripslashes()</code> - usuwa ukośniki wsteczne (\),</li>
<li><code>htmlspecialchars()</code> - zamienia znaki specjalne HTML na encje, dzięki czemu kod zostanie wyświetlony jako tekst.</li>
</ul>
<pre><code class="language-php">&lt;?php
echo trim("   Ala   ");                 // "Ala"
echo stripslashes("Ala\\ ma kota");     // "Ala ma kota"
echo htmlspecialchars("&lt;b&gt;Ala&lt;/b&gt;");   // "&amp;lt;b&amp;gt;Ala&amp;lt;/b&amp;gt;"
?&gt;</code></pre>
<p>Żeby nie powtarzać tych trzech wywołań dla każdego pola, zamyka się je w jednej funkcji i wywołuje ją na każdej danej z <code>$_POST</code>, np. <code>$name = test_input($_POST["name"]);</code></p>
<p><span class="important">Zadanie: </span> Napisz funkcję <code>test_input($data)</code>, która zwróci dane po kolei przepuszczone przez trim(), stripslashes() i htmlspecialchars(). Skopiuj formularz z zadania 3 i po jego wysłaniu wyświetl "Imię: {name}", "Komentarz: {comment}" i "Powiat: {powiat}", przepuszczając każde pole przez test_input().</p>
<p>Aby przetestować formularz, otwórz swój plik bezpośrednio w przeglądarce i wpisz w polu imię np. &lt;b&gt;Jan&lt;/b&gt;: <a href="tematy/Obsluga_formularzy/rozwiazania/zadanie4.php" target="_blank">tematy/Obsluga_formularzy/rozwiazania/zadanie4.php</a></p>
