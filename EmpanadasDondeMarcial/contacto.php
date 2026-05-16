<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactanos</title>
    <link rel="stylesheet" href="Contacto.css"> <!-- Conecto este html con Css -->
    <link rel="icon" type="image/png" href="iconomarcial.png"> <!-- Logo de la pagina -->
</head>

<body>

    <section class="contacto-container">
        <h1>Contactanos</h1>
        <p>¿Tienes alguna duda sobre nuestras empanadas? ¡Escríbenos!</p>

        <form action="procesar_contacto.php" method="POST">
            <div>
                <label for="nombre">Nombre:</label><br>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            <br>
            <div>
                <label for="mensaje">Mensaje:</label><br>
                <textarea id="mensaje" name="mensaje" rows="4" required></textarea>
            </div>
            <br>
            <button type="submit">Enviar Mensaje</button>
        </form>
    </section>

    <footer> <!-- Footer xd -->
        <p>&copy; Vista Carta <?php echo date("Y"); ?></p>
    </footer>

</body>

</html>