<?php
include 'database.php'; // Conectamos con tu BD

$db = new Database();
$conn = $db->connect();

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $correo = $_POST['correo'];
    $password = $_POST['password'];

    // Consulta para verificar si el usuario existe
    $query = "SELECT * FROM usuarios WHERE CORREO = :correo AND PASSWORD = :password";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':correo', $correo);
    $stmt->bindParam(':password', $password);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        // Si los datos son correctos, lo mandamos al index
        header("Location: index.php");
        exit();
    } else {
        $mensaje = "<p style='color:red;'>Correo o contraseña incorrectos.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Usuario</title>
    <link rel="icon" type="image/png" href="iconomarcial.png"> <!-- Logo de la pagina -->
    <link rel="stylesheet" href="Iniciar.css">
</head>

<body>
    <header>
    
    </header>

    <section>
        <h2>Acceso al sistema</h2> 
        <p>Ingrese sus datos para iniciar sesión.</p> 

        <?php echo $mensaje; ?> 

        <form action="iniciar.php" method="POST"> 
            
            <div>
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" required>
            </div>

            <div>
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div>
                <button type="submit">Iniciar Sesión</button> <!-- Boton de entrar -->
                <button type="reset">Limpiar</button> <!-- Boton de borrar -->
            </div>

        </form>

        <p>
            ¿No tienes cuenta?
            <a href="registrar.php">Regístrate aquí</a> <!-- Link a registro -->
        </p>

    </section>

    <footer>
        <p>&copy; <?php echo date("Y"); ?> - Sistema De Inicio De Sesion</p> <!-- Footer -->
    </footer>

</body>
</html>