<?php
require 'auth.php';
verificarRol(['admin', 'editor']);

require 'conexion.php';

// Agregar producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar_producto'])) {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];
    $material = $_POST['material'];
    $ubicacion = $_POST['ubicacion'];
    $precio = $_POST['precio'];
    $imagen = $_POST['imagen'];

    $stmt = $con->prepare("INSERT INTO productos (nombre, categoria, descripcion, material, ubicacion, precio, imagen) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssdds", $nombre, $categoria, $descripcion, $material, $ubicacion, $precio, $imagen);
    $stmt->execute();
    $stmt->close();
}

// Eliminar producto
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar_producto'])) {
    $producto_id = $_POST['producto_id'];

    $stmt = $con->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->bind_param("i", $producto_id);
    $stmt->execute();
    $stmt->close();
}

// Obtener productos
$productos = $con->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Administrar Productos</title>
    <link rel="stylesheet" href="admin.css">
</head>

<body>
    <h1>Administración de Productos</h1>

    <h2>Agregar Nuevo Producto</h2>
    <form method="post">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <select name="categoria" required>
            <option value="anillos">Anillos</option>
            <option value="collares">Collares</option>
            <option value="pulseras">Pulseras</option>
        </select>
        <input type="text" name="material" placeholder="Material" required>
        <input type="text" name="ubicacion" placeholder="Ubicación" required>
        <input type="number" step="0.01" name="precio" placeholder="Precio (USD)" required>
        <input type="text" name="imagen" placeholder="Nombre del archivo de imagen" required>
        <textarea name="descripcion" placeholder="Descripción del producto" required></textarea>
        <button type="submit" name="agregar_producto">Agregar Producto</button>
    </form>

    <h2>Productos Existentes</h2>
    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Acciones</th>
        </tr>
        <?php while ($producto = $productos->fetch_assoc()): ?>
            <tr>
                <td><?php echo $producto['nombre']; ?></td>
                <td>$<?php echo $producto['precio']; ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                        <button type="submit" name="eliminar_producto">Eliminar</button>
                    </form>
                    <a href="editar_producto.php?id=<?php echo $producto['id']; ?>">Editar</a>

                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>

</html>