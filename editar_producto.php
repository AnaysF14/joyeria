<?php
session_start();
require 'conexion.php';

// Verificar si el usuario tiene rol de editor o admin
if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] !== "editor" && $_SESSION['rol'] !== "admin")) {
    header("Location: index.php");
    exit();
}

// Verificar si se pasó un ID válido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: admin_productos.php");
    exit();
}

$id = $_GET['id'];

// Obtener el producto de la base de datos
$stmt = $con->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    header("Location: admin_productos.php");
    exit();
}

$producto = $resultado->fetch_assoc();
$stmt->close();

// Procesar la actualización del producto
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $precio = trim($_POST['precio']);
    $categoria = trim($_POST['categoria']);
    $descripcion = trim($_POST['descripcion']);
    $imagen_actual = $producto['imagen'];

    // Verificar si se subió una nueva imagen
    if (!empty($_FILES['imagen']['name'])) {
        $imagen = $_FILES['imagen']['name'];
        $ruta_imagen = "img/" . basename($imagen);

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta_imagen)) {
            $imagen_actual = $imagen; // Actualizar la imagen
        }
    }

    // Actualizar en la base de datos
    $stmt = $con->prepare("UPDATE productos SET nombre = ?, precio = ?, categoria = ?, descripcion = ?, imagen = ? WHERE id = ?");
    $stmt->bind_param("sdsssi", $nombre, $precio, $categoria, $descripcion, $imagen_actual, $id);

    if ($stmt->execute()) {
        header("Location: admin_productos.php?mensaje=Producto actualizado");
        exit();
    } else {
        $error = "Error al actualizar el producto.";
    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto - Joyería Elegancia</title>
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
        <h1 class="titulo-centrado">Editar Producto</h1>

        <?php if (isset($error)): ?>
            <script>
                Swal.fire("Error", "<?= $error; ?>", "error");
            </script>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data" class="admin-form">
            <label for="nombre">Nombre del Producto:</label>
            <input type="text" id="nombre" name="nombre" value="<?= htmlspecialchars($producto['nombre']); ?>" required>

            <label for="precio">Precio:</label>
            <input type="number" id="precio" name="precio" step="0.01" value="<?= htmlspecialchars($producto['precio']); ?>" required>

            <label for="categoria">Categoría:</label>
            <select id="categoria" name="categoria" required>
                <option value="anillos" <?= $producto['categoria'] == "anillos" ? "selected" : "" ?>>Anillos</option>
                <option value="collares" <?= $producto['categoria'] == "collares" ? "selected" : "" ?>>Collares</option>
                <option value="pulseras" <?= $producto['categoria'] == "pulseras" ? "selected" : "" ?>>Pulseras</option>
            </select>

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" required><?= htmlspecialchars($producto['descripcion']); ?></textarea>

            <label for="imagen">Imagen actual:</label>
            <img src="img/<?= htmlspecialchars($producto['imagen']); ?>" alt="Imagen del producto" width="150">
            <input type="file" id="imagen" name="imagen" accept="image/*">

            <button type="submit" class="btn-actualizar">Actualizar Producto</button>
        </form>
    </main>
</body>
</html>
