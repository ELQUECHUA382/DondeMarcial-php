<?php
include 'database.php';

$db = new Database();
$conn = $db->connect();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empanadas Donde Marcial</title> 
    <link rel="stylesheet" href="index.css"> 
    <link rel="icon" type="image/png" href="iconomarcial.png">
    <script src="index.js"></script> 
</head>

<body>

    <h1>Bienvenido a Empanadas Donde Marcial</h1>

    <section class="carta">
        <h2>¿Que quieres hacer?</h2>
        <select id="menuNavegacion" onchange="saltarPagina()">
            <option value="">-- Seleccione una opción --</option>
            <option value="registrar.html">Registrar Usuario</option>
            <option value="iniciar.html">Iniciar Sesión</option>
            <option value="carta.html">Ver la Carta</option>
        </select>
    </section>

    <hr> 

    <section class="registro-usuarios">
        <?php
        if ($conn) {

            if(isset($_POST['guardar'])){
                $nombre = $_POST['nombre'];
                $correo = $_POST['correo'];

                $sql = "INSERT INTO usuarios (NOMBRE, CORREO) VALUES (:nombre, :correo)";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':nombre', $nombre);
                $stmt->bindParam(':correo', $correo);

                if($stmt->execute()){
                    echo "<p style='color:green;'>¡Usuario guardado!</p>";
                    echo "<meta http-equiv='refresh' content='1'>"; 
                } else {
                    echo "<p style='color:red;'>Error al guardar</p>";
                }
            }

            // Mostrar lista de usuarios
            $query = "SELECT * FROM usuarios";
            $stmt = $conn->prepare($query);
            $stmt->execute();

            echo "<h2>Usuarios registrados:</h2>";
            while ($fila = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "Nombre: " . $fila['NOMBRE'] . " - Correo: " . $fila['CORREO'] . "<br>";
            }
        } else {
            echo "No se pudo conectar a la base de datos";
        }
        ?>

        <h3>Agregar usuario nuevo</h3>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="email" name="correo" placeholder="Correo" required>
            <button type="submit" name="guardar">Guardar</button>
        </form>
    </section>

    <img src="iconomarcial.png" alt="" style="max-width: 200px;">

    <footer>
        <p>&copy; Derechos Adquiridos <?php echo date("Y"); ?></p>
    </footer>

</body>
</html>