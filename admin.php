<?php
session_start();
require 'conexion.php';
require 'aes.php'; // <- necesario para descifrar correos

function enmascararCorreo($correo) {
    $partes = explode("@", $correo);
    $usuario = substr($partes[0], 0, 3) . str_repeat("*", max(0, strlen($partes[0]) - 3));
    return $usuario . '@' . $partes[1];
}

// Verificar si el usuario es administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== "admin") {
    $_SESSION['error_message'] = "No tienes permisos para acceder a esta página.";
    header("Location: index.php");
    exit();
}

// Obtener usuarios
$usuarios = [];
$result = $con->query("SELECT id, nombre, email, rol FROM usuarios");
while ($row = $result->fetch_assoc()) {
    $row['email'] = aes_decrypt($row['email']); // descifra el correo
    $usuarios[] = $row;
}

$productos = $con->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>

    <?php include 'header.php'; ?> <!-- Incluir la barra de navegación -->

    <main>
        <h1>Panel de Administración</h1>

        <section>
            <h2>Gestión de Usuarios</h2>
            <table>
                <tr>
                    <th>Nombre</th>
                    <th>Email (descifrado)</th>
                    <th>Rol</th>
                    <th>Acción</th>
                </tr>
                <?php foreach ($usuarios as $usuario): ?>
                    <tr>
                        <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                        <td>
                            <span id="email-<?= $usuario['id'] ?>">
                                <?= htmlspecialchars(enmascararCorreo($usuario['email'])) ?>
                            </span>
                            <button onclick="toggleCorreo(<?= $usuario['id'] ?>, '<?= htmlspecialchars($usuario['email'], ENT_QUOTES) ?>')">
                                👁 Descifrar
                            </button>
                        </td>

                        <td>
                            <form method="post" action="actualizar_rol.php">
                                <input type="hidden" name="user_id" value="<?= $usuario['id'] ?>">
                                <select name="nuevo_rol">
                                    <option value="usuario" <?= $usuario['rol'] == "usuario" ? "selected" : "" ?>>Usuario</option>
                                    <option value="editor" <?= $usuario['rol'] == "editor" ? "selected" : "" ?>>Editor</option>
                                    <option value="admin" <?= $usuario['rol'] == "admin" ? "selected" : "" ?>>Admin</option>
                                </select>
                                <button type="submit">Actualizar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>

        <section>
            <h2>Gestión de Productos</h2>
            <table>
                <tr>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Acciones</th>
                </tr>
                <?php while ($producto = $productos->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($producto['nombre']) ?></td>
                        <td>$<?= number_format($producto['precio'], 2) ?> USD</td>
                        <td>
                            <a href="editar_producto.php?id=<?= $producto['id'] ?>">Editar</a>
                            <a href="eliminar_producto.php?id=<?= $producto['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este producto?')">Eliminar</a>
                            <a href="agregar_producto.php">Agregar Producto</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </section>
    </main>

</body>

<script>
function toggleCorreo(id, correoReal) {
    const span = document.getElementById('email-' + id);
    const actual = span.textContent;

    if (actual.includes('*')) {
        span.textContent = correoReal;
        event.target.textContent = 'Ocultar';
    } else {
        const partes = correoReal.split("@");
        const visible = partes[0].slice(0, 3) + "*".repeat(Math.max(0, partes[0].length - 3)) + "@" + partes[1];
        span.textContent = visible;
        event.target.textContent = '👁 Descifrar';
    }
}
</script>

</html>
