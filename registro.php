<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

require 'aes.php';
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $pregunta = trim($_POST['pregunta'] ?? '');
    $recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

    // 🔹 Validar si el CAPTCHA fue completado
    $captchaSuccess = true;
    if (!empty($recaptchaResponse)) {
        $recaptchaSecret = "6LdsrPEqAAAAAFzX8OVZaCG4FRfo5625S3ox3TIv"; // Reemplaza con tu clave secreta de reCAPTCHA
        $recaptchaVerify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecret&response=$recaptchaResponse");
        $recaptchaData = json_decode($recaptchaVerify, true);

        if (!$recaptchaData || !$recaptchaData["success"]) {
            $captchaSuccess = false;
        }
    }

    // 🔹 Validaciones básicas del formulario
    if (!preg_match("/^[a-zA-ZÁÉÍÓÚáéíóúñÑ ]+$/", $nombre)) {
        echo json_encode(["status" => "error", "mensaje" => "El nombre solo puede contener letras y espacios"]);
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "mensaje" => "Correo inválido"]);
        exit();
    }

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
        echo json_encode(["status" => "error", "mensaje" => "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número."]);
        exit();
    }

    if (intval($pregunta) !== 7) {  
        echo json_encode(["status" => "error", "mensaje" => "Respuesta incorrecta a la pregunta de seguridad."]);
        exit();
    }

    // 🔹 Verificar si el correo ya está registrado
    $stmt = $con->prepare("SELECT id FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(["status" => "error", "mensaje" => "El correo ya está registrado."]);
        exit();
    }
    $stmt->close();

    // 🔹 Insertar usuario
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $cifrado_email = aes_encrypt($email);
    $stmt = $con->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, 'usuario')");
    $stmt->bind_param("sss", $nombre, $cifrado_email, $hashed_password);

    if ($stmt->execute()) {
        $mensajeCaptcha = $captchaSuccess ? "Registro exitoso" : "Registro exitoso, con verificación del CAPTCHA";
        echo json_encode(["status" => "success", "mensaje" => $mensajeCaptcha]);
    } else {
        echo json_encode(["status" => "error", "mensaje" => "Error en el registro: " . $con->error]);
    }

    $stmt->close();
    $con->close();
}
?>
