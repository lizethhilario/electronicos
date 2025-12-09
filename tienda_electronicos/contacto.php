<?php include "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contacto - tienda_electronicos</title>
    <link rel="stylesheet" href="Styles.css">
</head>
<body>

<h1 class="titulo-contacto">Contáctanos</h1>

<div class="contacto-form-container">
    <form action="" method="POST" class="form-contacto">

        <label>Nombre completo</label>
        <input type="text" name="nombre" required>

        <label>Correo electrónico</label>
        <input type="email" name="correo" required>

        <label>Mensaje</label>
        <textarea name="mensaje" rows="5" required></textarea>

        <button type="submit" class="btn-enviar">Enviar mensaje</button>
    </form>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre  = $_POST["nombre"];
    $correo  = $_POST["correo"];
    $mensaje = $_POST["mensaje"];

    $sql = "INSERT INTO contactos (nombre, correo, mensaje, fecha)
            VALUES ('$nombre', '$correo', '$mensaje', NOW())";

    if ($conexion->query($sql)) {
        echo "<div class='mensaje-enviado'>
                <h3>¡Mensaje guardado correctamente!</h3>
              </div>";
    } else {
        echo "<p>Error al guardar: " . $conexion->error . "</p>";
    }
}
?>

</body>
</html>