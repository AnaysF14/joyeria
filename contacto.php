<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulario de Contacto</title>
  <!-- Importación de SweetAlert2 para alertas interactivas -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet" href="contacto.css">
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> <!-- Carga Font Awesome -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>

</head>

<!--Este código es propiedad de Erika Anays Morales Flores-->

<body>
  <header>
    <?php
    session_start();
    ?>
    <?php include 'header.php'; ?>

  </header>

  <!-- Contenido principal -->
  <main>
    <h1>Formulario de Contacto</h1>

    <!-- Formulario de contacto -->
    <form id="contactoForm" action="procesarcon.php" method="POST">

      <div class="input-container">
        <label for="nombre">Nombre Completo</label>
        <input type="text" name="nombre" id="nombre" placeholder="Escribe tu nombre" required>
        <span class="error-message" id="nombreError">El nombre solo puede contener letras y espacios.</span>
      </div>

      <div class="input-container">
        <label for="email">Correo Electrónico</label>
        <input type="email" name="email" id="email" placeholder="ejemplo@correo.com" required>
        <span class="error-message" id="emailError">Ingresa un correo válido.</span>
      </div>

      <div class="input-container">
        <label for="mensaje">Mensaje</label>
        <textarea name="mensaje" id="mensaje" placeholder="Escribe tu mensaje (máximo 200 caracteres)" maxlength="200" required></textarea>
        <span class="error-message" id="mensajeError">El mensaje no puede estar vacío.</span>
        <div id="contadorCaracteres">200 caracteres restantes</div>
      </div>

      <button type="submit" class="btn-black" id="btnEnviar">Enviar Mensaje</button>
    </form>

<hr>
<h2>🔐 Subir un archivo cifrado</h2>
<form id="archivoForm" enctype="multipart/form-data">
  <div class="input-container">
    <label for="archivo">Selecciona un archivo</label>
    <input type="file" id="archivo" required>
  </div>
  <button type="submit" class="btn-black">Cifrar y Subir</button>
</form>
<hr>
<h2>📥 Archivos disponibles para descifrar</h2>
<div id="lista-archivos"></div>

  </main>

  <!-- Script externo para validaciones y chat en tiempo real -->
  <script src="contacto.js"></script>

</body>

</html>