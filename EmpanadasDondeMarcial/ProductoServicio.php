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
    <title>Productos y servicios</title>
   
    <link rel="stylesheet" href="ProductosServicio.css"> <!--Conecto este html con Css-->
    <link rel="icon" type="image/png" href="iconomarcial.png"> <!--Logo de la pagina-->
</head>

<body>

    <main>
    
    </main>

    <footer> <!--Footer xd-->
        <p>&copy; Vista Carta <?php echo date("Y"); ?></p>
    </footer>   
     
</body>
</html>