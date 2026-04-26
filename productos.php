<?php
session_start();
require 'conexion.php'; // Conexión a la base de datos

// Obtener productos de la base de datos
$resultado = $con->query("SELECT * FROM productos");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Productos - Joyería Elegancia</title>
    <link rel="stylesheet" href="productos.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>
    <header>
        <nav class="navbar">
            <div class="logo">
                <a href="index.php">Joyería Elegancia</a>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Inicio</a></li>
                <li><a href="nosotros.php">Nosotros</a></li>
                <li><a href="productos.php">Productos</a></li>
                <li><a href="contacto.php">Contacto</a></li>
                <?php if (isset($_SESSION['usuario'])): ?>
                    <a href="settings.php">Configuración</a>
                <?php else: ?>
                    <a href="login.html">Iniciar Sesión</a>
                <?php endif; ?>
                <?php if (isset($_SESSION['usuario'])): ?>
                    <li>
                        <?php echo htmlspecialchars($_SESSION['usuario']); ?>
                        <i class="fas fa-user-circle user-icon"></i>
                    </li>
                    <li><a href="logout.php" class="btn-logout">Cerrar Sesión</a></li>
                <?php else: ?>
                    <li><a href="registro.html">Registrarse</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Productos de Joyería</h1>

        <!-- 🔹 Filtro de Categorías -->
        <div class="filtro-container">
            <p>Categorías:</p>
            <div class="categoria-botones">
                <button class="categoria-btn active" data-categoria="todos">Todos</button>
                <button class="categoria-btn" data-categoria="anillos">Anillos</button>
                <button class="categoria-btn" data-categoria="collares">Collares</button>
                <button class="categoria-btn" data-categoria="pulseras">Pulseras</button>
            </div>
        </div>

        <section id="productos">
            <?php while ($producto = $resultado->fetch_assoc()): ?>
                <div class="producto"
                    data-categoria="<?= htmlspecialchars($producto['categoria']); ?>"
                    data-nombre="<?= htmlspecialchars($producto['nombre']); ?>"
                    data-material="<?= htmlspecialchars($producto['material']); ?>"
                    data-ubicacion="<?= htmlspecialchars($producto['ubicacion']); ?>"
                    data-descripcion="<?= htmlspecialchars($producto['descripcion']); ?>">

                    <img src="img/<?= htmlspecialchars($producto['imagen']); ?>" alt="<?= htmlspecialchars($producto['nombre']); ?>">
                    <h3><?= htmlspecialchars($producto['nombre']); ?></h3>
                    <p>$<?= number_format($producto['precio'], 2); ?></p>
                    <button class="info-btn">Más información</button>
                </div>
            <?php endwhile; ?>
        </section>
    </main>

    <!-- 🔹 Modal de Información -->
    <div id="modal-info" class="modal oculto">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modal-title"></h2>
            <p><strong>Material:</strong> <span id="modal-material"></span></p>
            <p><strong>Dónde comprar:</strong> <span id="modal-ubicacion"></span></p>
            <p><strong>Descripción:</strong> <span id="modal-descripcion"></span></p>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Joyería Elegancia. Todos los derechos reservados.</p>
    </footer>

    <script src="productos.js"></script>
</body>

</html>
