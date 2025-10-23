<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

$usuario_logueado = $_SESSION["usuario"];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido</title>
</head>
<body>

    <h1>Bienvenido, <?php echo htmlspecialchars($usuario_logueado); ?>!</h1>
    
    <a href="index.php?accion=logout">Cerrar Sesion</a>

</body>
</html>