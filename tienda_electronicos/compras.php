<?php include "conexion.php"; ?>

<?php 
// Recibir datos del producto (desde producto.php)
$producto = $_GET["producto"] ?? "";
$precio   = $_GET["precio"] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Compras - tienda_electronicos</title>
    <link rel="stylesheet" href="Styles.css">

    <script>
        // Calcular total automáticamente
        function calcularTotal() {
            let precio = parseFloat(document.getElementById("precio").value);
            let cantidad = parseInt(document.getElementById("cantidad").value);
            document.getElementById("total").value = (precio * cantidad).toFixed(2);
        }
    </script>

</head>
<body>

<h1 class="titulo-contacto">Registrar Compra</h1>

<div class="contacto-form-container">
    <form action="" method="POST" class="form-contacto">

        <label>Nombre completo</label>
        <input type="text" name="nombre" required>

        <label>Correo electrónico</label>
        <input type="email" name="correo" required>

        <label>Producto</label>
        <input type="text" name="producto" value="<?= $producto ?>" readonly>

        <label>Precio (S/ o $)</label>
        <input type="number" id="precio" value="<?= $precio ?>" readonly>

        <label>Cantidad</label>
        <input type="number" id="cantidad" name="cantidad" value="1" min="1" onchange="calcularTotal()" required>

        <label>Total</label>
        <input type="number" id="total" name="total" value="<?= $precio ?>" readonly>

        <button type="submit" class="btn-enviar">Registrar compra</button>
    </form>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre   = $_POST["nombre"];
    $correo   = $_POST["correo"];
    $producto = $_POST["producto"];
    $cantidad = $_POST["cantidad"];
    $total    = $_POST["total"];

    // Guardar en la base de datos
    $sql = "INSERT INTO compras (nombre, correo, producto, cantidad, total, fecha)
            VALUES ('$nombre', '$correo', '$producto', '$cantidad', '$total', NOW())";

    if ($conexion->query($sql)) {
        echo "<div class='mensaje-enviado'>
                <h3>¡Compra registrada correctamente!</h3>
            </div>";
    } else {
        echo "<p>Error al guardar: " . $conexion->error . "</p>";
    }
}
?>

</body>
</html>
