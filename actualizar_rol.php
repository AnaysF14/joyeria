<?php
session_start();
require 'conexion.php';

// Verificar si el usuario tiene rol de administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== "admin") {
    die("Acceso denegado.");
}

// Verificar que se haya enviado un ID de usuario válido
if (!isset($_POST['user_id'], $_POST['nuevo_rol'])) {
    die("Datos incompletos.");
}

$user_id = $_POST['user_id'];
$nuevo_rol = $_POST['nuevo_rol'];

// Actualizar el rol en la base de datos
$stmt = $con->prepare("UPDATE usuarios SET rol = ? WHERE id = ?");
$stmt->bind_param("si", $nuevo_rol, $user_id);
$stmt->execute();
$stmt->close();

header("Location: admin.php");
exit();
?>
