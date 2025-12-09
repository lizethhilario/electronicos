<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Principal</title>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        /* ==========================
           IMAGEN DE FONDO
        ========================== */
        .hero {
            background-image: url('imagen/fondo.jpg'); /* Tu imagen */
            background-size: cover;       /* Hace la imagen más grande */
            background-position: center;   /* Centra la imagen */
            background-repeat: no-repeat;
            height: 100vh;
            
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            text-align: center;
        }

        /* TEXTO CENTRAL - INICIO */
        .titulo-central {
            font-size: 4em;
            font-weight: bold;
            color: white;
            text-shadow: 3px 3px 10px black;
            margin-bottom: 30px;
            opacity: 0;
            animation: aparecer 1s forwards;
        }

        /* BOTÓN CENTRAL */
        .btn-inicio {
            text-decoration: none;
            color: white;
            background-color: rgba(0,0,0,0.7);
            padding: 20px 50px;
            font-size: 1.8em;
            border-radius: 12px;
            transition: 0.3s;
            opacity: 0;
            transform: translateY(40px);
            animation: entradaBoton 1s forwards 0.6s;
        }

        .btn-inicio:hover {
            background-color: rgba(0,0,0,0.9);
        }

        /* ANIMACIÓN TEXTO */
        @keyframes aparecer {
            to {
                opacity: 1;
            }
        }

        /* ANIMACIÓN BOTÓN */
        @keyframes entradaBoton {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>

    <section class="hero">

        <!-- TEXTO EN EL MEDIO -->
        <div class="titulo-central">INICIO</div>

        <!-- BOTÓN BAJO EL TEXTO -->
        <a href="index.php" class="btn-inicio">Entrar</a>

    </section>

</body>
</html>
