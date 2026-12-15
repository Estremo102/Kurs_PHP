<?php
// połączenie, które uczeń ma zamknąć w rozwiązaniu
$conn_utworzone = false;
try {
    $conn = new PDO("mysql:host=localhost", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn_utworzone = true;
} catch (PDOException $e) {
    $conn = null;
}
?>
