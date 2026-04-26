<?php
session_start();
require 'conexion.php';

// Verificar si el usuario tiene rol de editor o admin
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] !== "editor" && $_SESSION['rol'] !== "admin")) {
    $_SESSION['error_message'] = "No tienes permisos para acceder a esta página.";
    header("Location: index.php");
    exit();
}

// Obtener productos para edición
$productos = $con->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Editor</title>
    <link rel="stylesheet" href="admin.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo"><a href="index.php">Joyería Elegancia</a></div>
            <ul class="nav-links">
                <li><a href="productos.php">Productos</a></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Panel del Editor</h1>

        <!-- Sección de Gestión de Productos -->
        <section>
            <h2>Editar Productos</h2>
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
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </section>
    </main>

    <script>
        // Mostrar la alerta de permisos si está definida en la sesión
        <?php if (isset($_SESSION['error_message'])): ?>
            Swal.fire({
                icon: 'error',
                title: 'Acceso Denegado',
                text: '<?php echo $_SESSION['error_message']; ?>',
                confirmButtonText: 'Aceptar'
            });
            <?php unset($_SESSION['error_message']); // Eliminar el mensaje después de mostrarlo ?>
        <?php endif; ?>
    </script>
</body>
</html>
