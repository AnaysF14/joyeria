<?php
require 'conexion.php';

    // Este código es propiedad de Erika Anays Morales Flores
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $mensaje = trim($_POST['mensaje']);

    // Validación 1: Nombre solo con letras y espacios
    if (!preg_match("/^[a-zA-ZÁÉÍÓÚáéíóúñÑ ]+$/", $nombre)) {
        echo json_encode(["status" => "error", "message" => "El nombre solo puede contener letras y espacios."]);
        exit();
    }

    // Validación 2: Formato de correo válido
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Ingresa un correo válido."]);
        exit();
    }

    // Validación 3: Mensaje no vacío y no exceda 200 caracteres
    if (empty($mensaje) || strlen($mensaje) > 200) {
        echo json_encode(["status" => "error", "message" => "El mensaje no puede estar vacío ni exceder 200 caracteres."]);
        exit();
    }

    // Verificar si el correo ya existe en la base de datos
    $stmt = $con->prepare("SELECT * FROM contacto WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "El correo ya está registrado."]);
        exit();
    }

    // Insertar datos en la BD
    $stmt = $con->prepare("INSERT INTO contacto (nombre, email, mensaje) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $email, $mensaje);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Tu mensaje ha sido enviado con éxito."]);
    } else {
        echo json_encode(["status" => "error", "message" => "No se pudo enviar el mensaje."]);
    }

    $stmt->close();
    $con->close();
}
?>