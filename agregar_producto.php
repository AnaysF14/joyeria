<?php
session_start();
require 'conexion.php';

// Verificar si el usuario tiene rol de administrador
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== "admin") {
    header("Location: index.php");
    exit();
}

// Procesar el formulario cuando se envíe
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $precio = trim($_POST['precio']);
    $categoria = trim($_POST['categoria']);
    $descripcion = trim($_POST['descripcion']);
    $imagen = $_FILES['imagen']['name'];
    $ruta_imagen = "img/" . basename($imagen);

    // Subir la imagen al servidor
    if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_imagen)) {
        $stmt = $con->prepare("INSERT INTO productos (nombre, precio, categoria, descripcion, imagen) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sdsss", $nombre, $precio, $categoria, $descripcion, $imagen);
        
        if ($stmt->execute()) {
            header("Location: admin_productos.php?mensaje=Producto agregado exitosamente");
            exit();
        } else {
            $error = "Error al agregar el producto.";
        }
        
        $stmt->close();
    } else {
        $error = "Error al subir la imagen.";
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Producto - Joyería Elegancia</title>
    <link rel="stylesheet" href="admin.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo"><a href="index.php">Joyería Elegancia</a></div>
            <ul class="nav-links">
                <li><a href="admin_productos.php">Volver</a></li>
                <li><a href="logout.php">Cerrar Sesión</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1 class="titulo-centrado">Agregar Nuevo Producto</h1>

        <?php if (isset($error)): ?>
            <script>
                Swal.fire("Error", "<?= $error; ?>", "error");
            </script>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
            <label for="nombre">Nombre del Producto:</label>
            <input type="text" id="nombre" name="nombre" required>

            <label for="precio">Precio:</label>
            <input type="number" id="precio" name="precio" step="0.01" required>

            <label for="categoria">Categoría:</label>
            <select id="categoria" name="categoria" required>
                <option value="anillos">Anillos</option>
                <option value="collares">Collares</option>
                <option value="pulseras">Pulseras</option>
            </select>

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" required></textarea>

            <label for="imagen">Imagen:</label>
            <input type="file" id="imagen" name="imagen" accept="image/*" required>

            <button type="submit" class="btn-agregar">Agregar Producto</button>
        </form>
    </main>
</body>
</html>
