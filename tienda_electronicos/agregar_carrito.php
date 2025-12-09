<?php
session_start();

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$producto = [
    "img" => $_POST["img"],
    "nombre" => $_POST["nombre"],
    "precio" => $_POST["precio"]
];

$_SESSION['carrito'][] = $producto;

// Redirigir al carrito
header("Location: carrito.php");
exit;
?>
