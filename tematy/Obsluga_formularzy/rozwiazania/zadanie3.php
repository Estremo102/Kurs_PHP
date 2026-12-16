<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
Imię: <input type="text" name="name"><br>
Komentarz: <textarea name="comment" rows="5" cols="40"></textarea><br>
Powiat:
<input type="radio" name="powiat" value="tatrzanski">Tatrzański
<input type="radio" name="powiat" value="nowotarski">Nowotarski
<input type="radio" name="powiat" value="inny">Inny<br>
<input type="submit" value="Wyślij">
</form>
<?php
if( $_SERVER["REQUEST_METHOD"] == 'POST') {
    $name = $_POST['name'] ?? '';
    $comment = $_POST['comment'] ?? '';
    $powiat = $_POST['powiat'] ?? '';
    echo "Imię: {$name}
    Komentarz: {$comment}
    Powiat: {$powiat}";
}
?>