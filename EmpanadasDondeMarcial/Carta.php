<?php
// 1. Configuración de conexión (Para cuando uses phpMyAdmin)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dondemarcial"; // Cambia esto por el nombre de tu base de datos

// Conexión (comentada hasta que crees la BD para que no dé error)
// $conexion = mysqli_connect($host, $user, $pass, $db);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carta - Restaurante</title>
    
    <!-- Enlaces a tus archivos originales -->
    <link rel="icon" type="image/png" href="iconomarcial.png">
    <link rel="stylesheet" href="Carta.css">
    <script src="Carta.js"></script>
</head>

<body>

    <header>
        <h1>Nuestra Carta</h1>
    </header>

    <section class="carta">
        <h2>Seleccione una categoría</h2>

        <!-- Formulario o Select -->
        <select id="categoria" name="categoria" onchange="mostrarOpciones()">
            <option value="">-- Seleccione --</option>
            <option value="empanadas">Empanadas</option>
            <option value="bebidas">Bebidas</option>
            <option value="postres">Postres</option>
            
            <?php
            ?>
        </select>

        <div id="opciones">
                  
        </div>
    </section>

    <footer>
        <p>&copy; Vista Carta <?php echo date("Y"); ?> - Todos los derechos reservados</p>
    </footer>

</body>
</html>