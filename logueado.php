<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido - Joyería Elegancia</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?>!</h1>
    <p>Has iniciado sesión correctamente.</p>

    <!-- Enlace al panel de configuración del usuario -->
    <a href="settings.php">Configuración de Usuario</a>

    <!-- Enlace para cerrar sesión -->
    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>