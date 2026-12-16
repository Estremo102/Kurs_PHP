<?php
$nameErr = "";
$emailErr = "";
$powiatErr = "";
if( $_SERVER["REQUEST_METHOD"] == 'POST') {
    $name = test_input($_POST['name'] ?? '');
    $email = test_input($_POST['email'] ?? '');
    $comment = test_input($_POST['comment'] ?? '');
    $powiat = test_input($_POST['powiat'] ?? '');
    if (empty($_POST["name"])) {
        $nameErr = "Imię jest wymagane";
    } else {
        echo "Imię: {$name}";
    }
    if (empty($_POST["email"])) {
        $emailErr = "E-mail jest wymagany";
    } else {
        echo "E-mail: {$email}";
    }
    if(!empty($_POST["komentarz"])) {
        echo "Komentarz: {$comment}";
    }
    if (empty($_POST["powiat"])) {
        $powiatErr = "Powiat jest wymagany";
    } else {
        echo "Powiat: {$powiat}";
    }
}

function test_input($data) {
    return trim(stripslashes(htmlspecialchars($data)));
}
?>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
Imię: <input type="text" name="name"> 
<span class="error">* <?php echo $nameErr; ?></span><br>
E-Mail: <input type="text" name="email">
<span class="error">* <?php echo $emailErr; ?></span><br>
Komentarz: <textarea name="comment" rows="5" cols="40"></textarea><br>
Powiat:
<input type="radio" name="powiat" value="tatrzanski">Tatrzański
<input type="radio" name="powiat" value="nowotarski">Nowotarski
<input type="radio" name="powiat" value="inny">Inny
<span class="error">* <?php echo $powiatErr; ?></span><br>
<input type="submit" value="Wyślij">
</form>