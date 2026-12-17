<h3>Witaj świecie!</h3>
<p>Początek każdego kursu programowania jest w zwyczaju zaczynać od Hello world!. Aby napisać kod php należy użyć znacznika <pre><code class="language-php">&lt?php tu umieszczasz kod php ?&gt</code></pre></p>
<p>Znacznik zamykający ?&gt; jest potrzebny tylko wtedy, gdy po kodzie PHP w tym samym pliku pojawia się HTML, np. <pre><code class="language-php">&lt;p&gt;Dziś jest &lt;?php echo date('d.m.Y'); ?&gt;&lt;/p&gt;</code></pre></p>
<p>Jeśli plik zawiera wyłącznie kod PHP, dobrą praktyką (zalecaną przez standard PSR-12) jest pominięcie znacznika ?&gt; na końcu pliku. Wszystko, co znajdzie się za nim, nawet przypadkowa spacja lub pusta linia, zostanie wysłane do przeglądarki, co może spowodować błąd "headers already sent" przy funkcjach takich jak header(), setcookie() czy session_start().</p>
<p>Wyświetlanie danych na stronie odbywa się za pomocą komendy <pre><code class="language-php">echo "treść do wyświetlenia";</code></pre></p>
<p>Twoim zadaniem jest wyświetlenie na stronie tekstu "Hello world!" używając do tego języka PHP.</p>
                