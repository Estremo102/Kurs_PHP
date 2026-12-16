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
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Niepoprawny format e-maila";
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
Imię: <input type="text" name="name" value="<?php echo $name; ?>"> 
<span class="error">* <?php echo $nameErr; ?></span><br>
E-Mail: <input type="text" name="email" value="<?php echo $email; ?>">
<span class="error">* <?php echo $emailErr; ?></span><br>
Komentarz: <textarea name="comment" rows="5" cols="40"><?php echo $comment; ?></textarea><br>
Powiat:
<input type="radio" name="powiat" value="tatrzanski" <?php if ($powiat == "tatrzanski") echo "checked"; ?>>Tatrzański
<input type="radio" name="powiat" value="nowotarski" <?php if ($powiat == "nowotarski") echo "checked"; ?>>Nowotarski
<input type="radio" name="powiat" value="inny" <?php if ($powiat == "inny") echo "checked"; ?>>Inny
<span class="error">* <?php echo $powiatErr; ?></span><br>
<input type="submit" value="Wyślij">
</form>