<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros - Joyería Elegancia</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="nosotros.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> <!-- Carga Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<!--Este código es propiedad de Erika Anays Morales Flores-->

<body>
    <header>
    <?php
session_start();
?>

<?php include 'header.php'; ?>

    </header>

    <main>
        <h1>Sobre Nosotros</h1>

        <div class="section-container">
            <h2>Misión</h2>
            <p>Brindar a nuestros clientes productos de alta calidad que resalten su elegancia y estilo.</p>
        </div>

        <div class="section-container">
            <h2>Visión</h2>
            <p>Convertirnos en la joyería líder en tendencias y satisfacción al cliente.</p>
        </div>

        <div class="section-container">
            <h2>Valores</h2>
            <ul>
                <li>Calidad: Materiales seleccionados cuidadosamente.</li>
                <li>Confianza: Transparencia en cada compra.</li>
                <li>Innovación: Diseños exclusivos y modernos.</li>
            </ul>
        </div>

        <!-- 1️⃣ Botón para mostrar/ocultar historia -->
        <button id="toggle-historia" class="btn-cargar">📖 Mostrar Historia</button>

        <!-- Contenedor de la historia (inicialmente oculto) -->
        <div id="historia" class="historia-container oculto">
            <p>La historia de la joyería se remonta a las antiguas civilizaciones, 
                donde las joyas eran símbolo de estatus y poder. 
                En Joyería Elegancia, continuamos con esta tradición ofreciendo 
                piezas exclusivas y artesanales, fusionando lo clásico con lo moderno.
                Nuestra pasión por la calidad y el diseño nos ha convertido 
                en referentes de elegancia.</p>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Joyería Elegancia. Todos los derechos reservados.</p>
    </footer>

    <script src="nosotros.js"></script>

</body>
</html>
