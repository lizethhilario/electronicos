<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito de compras</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1 class="titulo">🛒 Carrito de Compras</h1>

<a href="index.php" class="btn-cat">← Seguir comprando</a>

<div class="contenedor">

<?php 
if (!empty($_SESSION["carrito"])) {
    foreach ($_SESSION["carrito"] as $index => $item): 
?>
        <div class="card">
            <img src="<?= $item['img'] ?>" alt="">
            <h3><?= $item["nombre"] ?></h3>
            <p class="precio">$<?= $item["precio"] ?></p>

            <form action="eliminar.php" method="POST">
                <input type="hidden" name="id" value="<?= $index ?>">
                <button type="submit" style="background:red;">Eliminar</button>
            </form>
        </div>
<?php 
    endforeach;
} else {
    echo "<h2 style='text-align:center;'>Tu carrito está vacío 🛒</h2>";
}
?>
</div>

</body>
</html>
