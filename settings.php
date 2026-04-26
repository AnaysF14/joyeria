<?php 
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$stmt = $con->prepare("SELECT nombre, email, mfa_enabled, avatar FROM usuarios WHERE id = ?");
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$stmt->bind_result($nombre, $email, $mfa_enabled, $avatar);
$stmt->fetch();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Configuración de Usuario - Joyería Elegancia</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="settings.css">
</head>

<body>

<?php include 'header.php'; ?> <!-- Agregar la barra de navegación -->

<main>
    <h1>Configuración de Usuario</h1>
    <p>Bienvenido, <?php echo $_SESSION['usuario']; ?> (Rol: <?php echo $_SESSION['rol']; ?>)</p>

    <form action="actualizar_configuracion.php" method="post" enctype="multipart/form-data">
        <h2>Avatar</h2>
        <div class="avatar-container">
            <img src="uploads/avatars/<?php echo $avatar; ?>" alt="Avatar" class="avatar-image">
            <input type="file" name="avatar" accept="image/*">
        </div>

        <h2>Cambiar Contraseña</h2>
        <div class="input-container">
            <input type="password" name="current_password" id="current_password" placeholder="Contraseña Actual">
        </div>
        <div class="input-container">
            <input type="password" name="new_password" id="new_password" placeholder="Nueva Contraseña">
        </div>
        <div class="input-container">
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirmar Nueva Contraseña">
        </div>

        <h2>Información Personal</h2>
        <div class="input-container">
            <input type="text" name="nombre" placeholder="Nombre" value="<?php echo $nombre; ?>" required>
        </div>
        <div class="input-container">
            <input type="email" name="email" placeholder="Email" value="<?php echo $email; ?>" required>
        </div>

        <h2>MFA (Autenticación de Dos Factores)</h2>
        <label>
            <input type="checkbox" name="mfa_enabled" value="1" <?php echo $mfa_enabled ? 'checked' : ''; ?>> Activar MFA
        </label>

        <button type="submit" class="btn-black">Guardar Cambios</button>
    </form>

    <div style="text-align: center; margin-top: 20px;">
        <a href="index.php" class="btn-regresar">Regresar</a>
    </div>
</main>

</body>
</html>
