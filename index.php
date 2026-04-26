<?php
session_start();
?>
<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Joyería Elegancia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> <!-- Carga Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <main>
        <!-- Mostrar mensaje de error si no tiene permisos con SweetAlert -->
        <?php if (isset($_SESSION['error_message'])): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Acceso Denegado',
                    text: '<?php echo $_SESSION['error_message']; ?>',
                    confirmButtonText: 'Aceptar'
                });
            </script>
            <?php unset($_SESSION['error_message']); // Eliminar el mensaje después de mostrarlo ?>
        <?php endif; ?>

        <h1 class="titulo-centrado">Bienvenidos a Joyería Elegancia</h1>

        <section class="carrusel">
            <div class="carrusel-container">
                <button id="prev" class="carrusel-btn prev">&#10094;</button>
                <div class="carrusel-slide">
                    <img src="img/imagen1.webp" alt="Joyería 1">
                    <img src="img/imagen2.webp" alt="Joyería 2">
                    <img src="img/imagen3.webp" alt="Joyería 3">
                    <img src="img/imagen4.webp" alt="Joyería 4">
                </div>
                <button id="next" class="carrusel-btn next">&#10095;</button>
            </div>
        </section>

        <div class="contenedor-boton">
            <button class="btn-ver-productos" onclick="location.href='productos.php'">Ver Productos</button>
        </div>
    </main>

    <section id="comentarios">
        <h2>Opiniones o Preguntas de Nuestros Usuarios</h2>
        <div class="comentario-container">
            <input type="text" id="comentario-input" placeholder="Escribe tu opinión">
            <button id="agregar-comentario"><i class="fas fa-plus"></i> Agregar Comentario</button>
        </div>
        <ul id="lista-comentarios"></ul>
    </section>

    <section id="noticias">
        <h2>Últimas Noticias de Joyería</h2>
        <div id="noticias-container">
            <p>Cargando noticias...</p>
        </div>
    </section>

    <footer>
        <p>&copy; 2025 Joyería Elegancia. Todos los derechos reservados.</p>
    </footer>

    <script src="index.js"></script>
    <script src="noticias.js"></script>
</body>

</html>
