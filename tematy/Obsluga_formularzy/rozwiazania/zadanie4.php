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
    $name = test_input($_POST['name']) ?? '';
    $comment = test_input($_POST['comment']) ?? '';
    $powiat = test_input($_POST['powiat']) ?? '';
    echo "Imię: {$name}
    Komentarz: {$comment}
    Powiat: {$powiat}";
}

function test_input($data) {
    return trim(stripslashes(htmlspecialchars($data)));
}
?>