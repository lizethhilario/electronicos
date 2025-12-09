<?php 

$categorias = [
    "laptops" => "Laptops",
    "celulares" => "Celulares",
    "audifonos" => "Audífonos",
    "accesorios" => "Accesorios"
];

$productos = [
    "laptops" => [
        ["img" => "imagen/hp.jpg", "nombre" => "Laptop HP Caracteristicas son ram: 8GB; almacenamiento: 256GB SSD; procesador: Intel Core i3; pantalla: 14 pulgadas ", "precio" => 2850],
        ["img" => "imagen/ideapad.jpg", "nombre" => "Laptop IDEAPAD caracteristica son ram: 16GB; almacenamiento: 512GB SSD; procesador: Ryzen 5 7520U; pantalla: 15.6 pulgadas","precio" => 2780],
        ["img" => "imagen/lenovo.jpg", "nombre" => "Laptop Lenovo  caracteristica son ram: 16GB; almacenamiento: 512GB SSD; procesador: Ryzen 5 7520U; pantalla: 15.6 pulgadas", "precio" => 4900],
        ["img" => "imagen/asus.jpg", "nombre" => "Laptop Asus caracteristicas son ram: 8GB; almacenamiento: 512GB SSD; procesador: Intel Core i5; pantalla: 14 pulgadas", "precio" => 3950],
        ["img" => "imagen/acer.jpg", "nombre" => "Laptop Acer caracteristicas son ram: 16GB; almacenamiento: 1TB SSD; procesador: Intel Core i7; pantalla: 15.6 pulgadas", "precio" => 4820],
        ["img" => "imagen/toshiba.jpg", "nombre" => "Laptop Toshiba caracteristicas son  ram: 8GB; almacenamiento: 512GB SSD; procesador: Intel Core i5; pantalla: 15 pulgadas", "precio" => 3100],
        ["img" => "imagen/dell.jpg", "nombre" => "Laptop Dell caracteristicas son ram: 8GB; almacenamiento: 256GB SSD; procesador: Intel Core i3; pantalla: 14 pulgadas", "precio" => 3250],
        ["img" => "imagen/msi.jpg", "nombre" => "Laptop Msi caracteristicas son ram: 16GB; almacenamiento: 512GB SSD; procesador: Intel Core i7; pantalla: 15.6 pulgadas", "precio" => 4300],
    ], 

    "celulares" => [
        ["img" => "imagen/samsun.jpg", "nombre" => "samsung caracteristica son: ram: 8GB; almacenamiento: 128GB; pantalla: 6.5 pulgadas ", "precio" => 650],
        ["img" => "imagen/moto.jpg", "nombre" => "motorola caracteristica son ram: 4GB; almacenamiento: 64GB; pantalla: 6.4 pulgadas", "precio" => 320],
        ["img" => "imagen/huawei.jpg", "nombre" => "Huawei caracteristica son ram: 6GB; almacenamiento: 128GB; pantalla: 6.6 pulgadas", "precio" => 500],
        ["img" => "imagen/xiaomi.jpg", "nombre" => "Xiaomi caracteristica son ram: 8GB; almacenamiento: 256GB; pantalla: 6.7 pulgadas", "precio" => 520],
        ["img" => "imagen/honor.jpg", "nombre" => "Honor caracteristica son ram: 6GB; almacenamiento: 128GB; pantalla: 6.5 pulgadas", "precio" => 480],
        ["img" => "imagen/oppo.jpg", "nombre" => "Oppo caracteristica son ram: 8GB; almacenamiento: 256GB; pantalla: 6.7 pulgadas", "precio" => 620],
    ],

    "audifonos" => [
        ["img" => "imagen/sen.jpg", "nombre" => "Audífonos Sennheiser tipo: cableados; calidad: alta fidelidad", "precio" => 55],
        ["img" => "imagen/bose.jpg", "nombre" => "Audifonos Bose tipo: cableados; graves: potentes", "precio" => 40],
        ["img" => "imagen/jbl.jpg", "nombre" => "Audifonos Jbl tipo: inalámbricos; batería: 15h", "precio" => 30],
        ["img" => "imagen/phil.jpg", "nombre" => "Audifonos Philips  tipo: inalámbricos; batería: 18h", "precio" => 60],
    ],

    "accesorios" => [
        ["img" => "imagen/holser.jpg", "nombre" => "Holder de celular; material: plástico; rotación: 360°", "precio" => 45],
        ["img" => "imagen/cargador.jpg", "nombre" => "Cargador; potencia: 20W; tipo: USB-C", "precio" => 35],
        ["img" => "imagen/funda.jpg", "nombre" => "Fundas para celulares; material: silicona; modelos: universales", "precio" => 25],
        ["img" => "imagen/perso.jpg", "nombre" => "Fundas especiales; estilo: personalizado; material: TPU", "precio" => 25],
    ]
];


$categoriaSeleccionada = $_GET["categoria"] ?? "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Tienda Electrónicos</title>
    <link rel="stylesheet" href="Styles.css">
</head>
<body>

<header>
    <h1>Nuestros Productos</h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="producto.php">Productos</a>
        <a href="contacto.php">Contacto</a>
        <a href="carrito.php">🛒 Ver carrito</a>
    </nav>
</header>

<section class="productos">

    <h2>Selecciona una Categoría</h2>

    <div class="categorias">
        <?php foreach ($categorias as $id => $nombre): ?>
            <a class="btn-cat" href="producto.php?categoria=<?= $id ?>">
                <?= $nombre ?>
            </a>
        <?php endforeach; ?>
    </div>

    <hr>

    <?php if ($categoriaSeleccionada): ?>
        <h2><?= $categorias[$categoriaSeleccionada] ?></h2>

        <!-- CONTENEDOR CENTRADO -->
        <div class="contenedor-productos">
            <div class="grid">

                <?php foreach ($productos[$categoriaSeleccionada] as $p): ?>
                <div class="card">

                    <img src="<?= $p['img'] ?>" alt="">
                    <h3><?= $p["nombre"] ?></h3>
                    <p>$<?= $p["precio"] ?></p>

                    <form action="agregar_carrito.php" method="POST">
                        <input type="hidden" name="img" value="<?= $p['img'] ?>">
                        <input type="hidden" name="nombre" value="<?= $p['nombre'] ?>">
                        <input type="hidden" name="precio" value="<?= $p['precio'] ?>">
                        <button type="submit" class="btn">Agregar al carrito</button>
                    </form>

                    <a class="btn" href="compras.php?producto=<?= $p['nombre'] ?>&precio=<?= $p['precio'] ?>">Comprar</a>

                </div>
                <?php endforeach; ?>

            </div> <!-- grid -->
        </div> <!-- contenedor -->
    <?php endif ?>

</section>

<!-- ❄️ NIEVE -->
<script>
function crearNieve() {
    let copo = document.createElement("div");
    copo.innerHTML = "❄️";
    copo.style.position = "fixed";
    copo.style.left = Math.random() * window.innerWidth + "px";
    copo.style.top = "-20px";
    copo.style.fontSize = (Math.random() * 15 + 10) + "px";
    copo.style.opacity = Math.random();
    copo.style.animation = "caida 4s linear";
    document.body.appendChild(copo);
    setTimeout(() => { copo.remove(); }, 4000);
}
setInterval(crearNieve, 200);
</script>

<style>
@keyframes caida {
    to { transform: translateY(100vh); }
}
</style>

</body>
</html>

