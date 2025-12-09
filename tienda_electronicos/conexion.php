<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tienda_db";  // <-- tu base REAL

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>

