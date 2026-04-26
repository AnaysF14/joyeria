<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$nombre = $_POST['nombre'];
$email = $_POST['email'];
$mfa_enabled = isset($_POST['mfa_enabled']) ? 1 : 0; // Verifica si la casilla de MFA fue marcada

// Verificar si se ingresó la contraseña para cambio (pero no hacerla obligatoria)
$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (!empty($current_password) && !empty($new_password) && $new_password === $confirm_password) {
    // Verificar contraseña actual antes de cambiarla
    $query = "SELECT password FROM usuarios WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('i', $usuario_id);
    $stmt->execute();
    $stmt->bind_result($hashed_password);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current_password, $hashed_password)) {
        die('Contraseña actual incorrecta');
    }

    // Si la contraseña es válida, actualizarla
    $new_hashed_password = password_hash($new_password, PASSWORD_BCRYPT);
    $query = "UPDATE usuarios SET password = ? WHERE id = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param('si', $new_hashed_password, $usuario_id);
    $stmt->execute();
    $stmt->close();
}

// Procesar la subida del avatar (opcional)
$query = "SELECT avatar FROM usuarios WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$stmt->bind_result($avatar_actual);
$stmt->fetch();
$stmt->close();

if (!empty($_FILES['avatar']['name']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
    $nombre_archivo = basename($_FILES['avatar']['name']);
    $ruta_temporal = $_FILES['avatar']['tmp_name'];
    $ruta_destino = 'uploads/avatars/' . $nombre_archivo;

    if (move_uploaded_file($ruta_temporal, $ruta_destino)) {
        $avatar = $nombre_archivo;
    } else {
        die('Error al subir el avatar');
    }
} else {
    $avatar = $avatar_actual;
}

// Actualizar información del usuario (nombre, email, avatar, MFA)
$query = "UPDATE usuarios SET nombre = ?, email = ?, mfa_enabled = ?, avatar = ? WHERE id = ?";
$stmt = $con->prepare($query);
$stmt->bind_param('ssisi', $nombre, $email, $mfa_enabled, $avatar, $usuario_id);
$stmt->execute();
$stmt->close();

header('Location: settings.php');
exit();
?>
