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
            <?php if ($_SESSION['rol'] === "admin"): ?>
                <li><a href="admin.php">Administrador</a></li>
            <?php elseif ($_SESSION['rol'] === "editor"): ?>
                <li><a href="editor.php">Editor</a></li>
            <?php endif; ?>
            <li><a href="settings.php">Configuración</a></li>
            <!-- Aquí aparece el nombre del usuario -->
            <li><a href="#"><?php echo $_SESSION['usuario']; ?></a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        <?php else: ?>
            <li><a href="login.html">Iniciar Sesión</a></li>
        <?php endif; ?>
        <li><a href="registro.html">Registro</a></li>
    </ul>
</nav>
