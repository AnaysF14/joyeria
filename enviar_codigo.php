<?php
session_start();
require 'conexion.php'; // Asegúrate de tener tu conexión a la BD aquí.

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Instala PHPMailer con Composer

$email = $_POST['email']; // El email del usuario que intenta autenticarse
$codigo = rand(100000, 999999); // Genera un código de 6 dígitos

$_SESSION['codigo_mfa'] = $codigo; // Guarda el código en la sesión

// Configuración de PHPMailer
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.tudominio.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'tuemail@tudominio.com';
    $mail->Password = 'tucontraseña'; 
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('tuemail@tudominio.com', 'Tu Empresa');
    $mail->addAddress($email);
    
    $mail->Subject = 'Tu código de autenticación';
    $mail->Body = "Tu código de verificación es: $codigo";

    $mail->send();
    echo json_encode(["success" => true, "message" => "Código enviado"]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => "Error enviando correo: " . $mail->ErrorInfo]);
}
?>
