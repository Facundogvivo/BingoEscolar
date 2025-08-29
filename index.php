<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bingo Night</title>
    <link rel="icon" type="image/x-icon" href="assets/logo.ico">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <main class="container">
        <h1>Bingo Night</h1>

        <!-- Sección de introducción -->
        <section class="introduccion">
            <p style="text-align:justify">En este formulario podrás comprar tu asiento, que incluye un cartón válido
                para jugar durante todo la noche. (Se entregará a la entrada del evento)</p>
            <p style="text-align:center">📌 Valor por persona: $12.000</p>
            <p style="text-align:justify">Tener en consideración los siguientes aspectos:</p>
            <ul>
                <li style="text-align:justify">Cartones adicionales se podrán comprar el día del evento, sin límite
                    ($5.000 c/u).</li>
                <li style="text-align:justify">La distribución de asientos es por orden de llegada.</li>
                <li style="text-align:justify">Las puertas se abrirán a las 18:30 hrs el 01 de agosto de
                    2025.</li>
                <li style="text-align:justify"><strong>No se venderán entradas el día del evento para resguardar la
                        comodidad de todos los participantes.</strong></li>
            </ul>
        </section>

        <!-- Sección de datos bancarios -->
        <section class="datos-transferencia">
            <h3>Datos para transferencia</h3>
            <p style="text-align:justify"><strong>Nombre:</strong> Asociación de padres y apoderados del Saint Gabriel´s
                School</p>
            <p style="text-align:justify"><strong>RUT:</strong> 71.378.700-0</p>
            <p style="text-align:justify"><strong>Banco:</strong> Scotiabank</p>
            <p style="text-align:justify"><strong>Cuenta corriente Nº:</strong> 740897703</p>
            <p style="text-align:justify"><strong>Correo:</strong> comunicaciones.cgpsangabriel@gmail.com</p>
            <p style="text-align:justify">Adjunta el comprobante de transferencia en el formulario de más abajo.</p>
        </section>

        <!-- Contador -->
        <div id="contador" class="contador">Cargando...</div>

        <!-- Formulario -->
        <form action="reservar.php" method="POST" class="form" enctype="multipart/form-data">
            <label for="nombre">Nombre:</label>
            <input type="text" name="nombre" required onchange="mostrarPalabra('nombre');">

            <label for="email">Correo electrónico:</label>
            <input type="email" name="email" required>

            <label for="telefono">Número de teléfono:</label>
            <input type="tel" name="telefono" required placeholder="Ej: +56912345678">

            <label for="cantidad">Cantidad de asientos:</label>
            <input type="number" name="cantidad" min="1" max="10" required>

            <label for="comprobante">Subir comprobante (PDF o imagen):</label>
            <input type="file" name="comprobante" accept=".jpg,.jpeg,.png,.pdf" required>

            <button type="submit">Reservar</button>
            <br><br>

            <!-- Botón oculto inicialmente -->
            <a href="admin/login.php" id="enlace-admin"
                style="display: none; background-color: #1a73e8; color: white; padding: 0.8rem 1.4rem; text-decoration: none; border-radius: 8px; font-weight:bold; font-size: 1.1rem; transition: background-color 0.2s ease; text-align: center; width: 100%; box-sizing: border-box;">Panel
                Administrativo</a>
        </form>

        <!-- Zona secreta -->
        <div id="zona-secreta" style="height: 40px; width: 100%;"></div>

        <?php require_once 'assets/footer.php'; ?>
    </main>
    <script src="js/contador.js"></script>
    <script>
        const enlaceAdmin = document.getElementById("enlace-admin");
        const zonaSecreta = document.getElementById("zona-secreta");

        document.addEventListener("keydown", function (e) {
            if (e.altKey && e.key.toLowerCase() === "a") {
                enlaceAdmin.style.display = "inline-block";
            }
        });

        let presionado = false;
        let tiempoPresionado;

        zonaSecreta.addEventListener("touchstart", function () {
            presionado = true;
            tiempoPresionado = setTimeout(function () {
                if (presionado) {
                    enlaceAdmin.style.display = "inline-block";
                }
            }, 1000);
        });

        zonaSecreta.addEventListener("touchend", function () {
            presionado = false;
            clearTimeout(tiempoPresionado);
        });
    </script>

</body>

</html>