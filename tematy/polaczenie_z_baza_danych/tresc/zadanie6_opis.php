<h3>Dodawanie danych</h3>
<p>Dodawanie danych również jak dwie poprzednie operacje jest zapytaniem nie zwracającym wyników, a więc po raz kolejny zapytanie wysyłamy za pomocą funkcji exec()</p>
<pre><code class="language-php">&lt;?php
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "myDBPDO";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  $sql = "INSERT INTO MyGuests (firstname, lastname, email)
  VALUES ('John', 'Doe', 'john@example.com')";
  $conn->exec($sql);
  echo "Nowy rekord utworzony pomyślnie";
} catch(PDOException $e) {
  echo $sql . "<br>" . $e->getMessage();
}

$conn = null;
?&gt; </code></pre>
<div class="wymaga-zadan" data-zadania="4,5">
    <p class="polecenie">W poprzednim zadaniu została dodana tabela, teraz pora uzupełnić ją danymi. Dodaj do bazy przykładowe dane.</p>
    <p class="najpierw">Najpierw wykonaj poprzednie dwa zadania, żeby utworzyć bazę danych i tabelę, do której dodasz dane</p>
</div>