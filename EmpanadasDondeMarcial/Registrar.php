<?php
// 1. Conexión a la base de datos
include 'database.php';
$db = new Database();
$conn = $db->connect();

$mensaje = "";

// 2. Lógica para procesar el formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') 
    {
    $nombre   = $_POST['nombre'];
    $correo   = $_POST['correo'];
    $password = $_POST['password'];
    $rol      = $_POST['Rol']; 
    

    if ($conn) 
    {
        $sql = "INSERT INTO usuarios (NOMBRE, CORREO, PASSWORD, ROL) VALUES (:nombre, :correo, :password, :rol)";
        $stmt = $conn->prepare($sql);
        
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':rol', $rol);

        if ($stmt->execute()) 
        {
            $mensaje = "<p style='color:green;'>¡Registro exitoso! Ya puedes iniciar sesión.</p>";
        } 
        else 
        {
            $mensaje = "<p style='color:red;'>Error al registrar el usuario.</p>";
        }
    }  
    } 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Usuario</title>
    <link rel="icon" type="image/png" href="iconomarcial.png"> <!--Logo de la pagina-->
    <link rel="stylesheet" href="Registrar.css"> <!--Linkeado a Registrar.css-->
</head>

<body>

    <header>
        <h1>Registrar Usuario</h1>
    </header>

    <nav>
        <ul>
            <!-- Actualiza los enlaces a .php si ya cambiaste esos archivos -->
            <li><a href="acercade.php">Acerca de</a></li>
            <li><a href="ProductosServicio.php">Servicios</a></li>
            <li><a href="contacto.php">Contacto</a></li>
            <li><a href="iniciar.php">Ir al Login</a></li>
        </ul>
    </nav>

    <section>
        <h2>Formulario de registro</h2>
        <p>Realice el siguiente formulario para registrarse.</p>

        <!-- Mostramos el mensaje de éxito o error -->
        <?php echo $mensaje; ?>

        <form action="registrar.php" method="post">

            <div>
                <label for="nombre">Nombre Completo:</label><br>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            <br>

            <div>
                <label for="correo">Correo Electrónico:</label><br>
                <input type="email" id="correo" name="correo" required>
            </div>
            <br>

            <div>
                <label for="password">Contraseña:</label><br>
                <input type="password" id="password" name="password" required>
            </div>
            <br>

            <div>
                <label>Rol Usuario:</label><br>
                <select name="Rol">
                    <option value="Comprador">Comprador</option>
                    <option value="Trabajador">Trabajador</option>
                    <option value="Administrador">Administrador</option>
                </select>
            </div>
            <br>

            <div>
                <button type="submit">Registrar</button>
                <button type="reset">Limpiar</button>
            </div>

        </form>
    </section>
    
    <footer>
        <p>&copy; <?php echo date("Y"); ?> - Registro de Usuarios</p>
    </footer>

</body>
</html>