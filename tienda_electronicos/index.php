<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Electrónicos</title>
    <link rel="stylesheet" href="Styles.css">
</head>
<body>

    <!-- 🔔 BANNER NAVIDEÑO -->
    <div class="banner-navidad">
        🎄✨ ¡Ofertas especiales en toda la tienda! ✨🎁
    </div>

    <header class="encabezado">
        <div class="texto-titulo">
            <h1>Mi Tienda de Electrónicos</h1>
        </div>

        <img src="imagen/logo.png" alt="Ventas Electrónicos" class="imagen-lateral">
    </header>
    
    <nav>
        <a href="index.php">Inicio</a>
        <a href="producto.php">Producto</a>
        <a href="contacto.php">Contacto</a>
    </nav>

    <!-- 🔵 SECCIÓN COMPLETA DE BIENVENIDA + VIDEO + MISIÓN Y VISIÓN -->
    <section class="bienvenida">

        <!-- Primera fila: Bienvenida + Video -->
        <div class="fila-bienvenida">

            <div class="texto-bienvenida">
                <h2>Bienvenido</h2>
                <p>Somos la solución que necesitabas brindándote 
                    los mejores productos como: laptops, celulares, 
                    audífonos y accesorios al mejor precio.</p>
            </div>

            <video class="video-bienvenida" controls autoplay muted loop>
                <source src="imagen/tik.mp3" type="video/mp3">
            </video>

        </div>

        <!-- Segunda fila: Misión y Visión -->
        <div class="fila-mision-vision">

            <div class="mision">
                <h2>Misión</h2>
                <p>Ofrecer soluciones tecnológicas innovadoras y personalizadas, facilitando
                    la vida de nuestros clientes con productos de calidad y un servicio 
                    excepcional, impulsando la conectividad y la modernización.</p>
            </div>

            <div class="vision">
                <h2>Visión</h2>
                <p>Ser la tienda de referencia en tecnología, reconocida por la excelencia 
                    en productos, asesoría experta y un compromiso constante con la satisfacción
                    del cliente y el desarrollo sostenible.</p>
            </div>

        </div>

    </section>
    <!-- 🔵 FIN DE SECCIÓN (YA NO HAY DUPLICADOS) -->

    <!-- ❄️ NIEVE CAYENDO -->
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
