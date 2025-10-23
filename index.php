<?php
if (isset($_GET['accion']) && $_GET['accion'] == 'logout') {
    session_start();
    session_unset();
    session_destroy();
    
    if (isset($_COOKIE["usuario_cookie"])) {
        setcookie("usuario_cookie", "", time() - 3600, "/");
    }
    
    header("Location: index.php");
    exit;
}

session_start();

if (isset($_COOKIE["usuario_cookie"]) && !isset($_SESSION["usuario"])) {
    $_SESSION["usuario"] = $_COOKIE["usuario_cookie"];
}

if (isset($_SESSION["usuario"])) {
    header("Location: inicio.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuarios_validos = [
        "angel" => "a123",     
        "raul"  => "r456",    
        "monica"   => "m789",
        "pepe"  => "llave",     
    ];
    
    $user = $_POST["user"];
    $pass = $_POST["pass"];

    if (isset($usuarios_validos[$user]) && $usuarios_validos[$user] === $pass) {
        
        $_SESSION["usuario"] = $user; 

        if (isset($_POST["recordarme"])) {
            setcookie("usuario_cookie", $user, time() + (86400 * 30), "/");
        }
        header("Location: inicio.php");
        exit;

    } else {

        header("Location: error.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <form action="index.php" method="POST">
        <div>
            <label for="user">USER:</label>
            <input type="text" id="user" name="user" required>
        </div>
        <div>
            <label for="pass">PASS:</label>
            <input type="password" id="pass" name="pass" required>
        </div>
        <div>
            <input type="checkbox" id="recordarme" name="recordarme">
            <label for="recordarme">recuerdame</label>
        </div>
        <button type="submit">ingresar</button>
    </form>

</body>
</html>