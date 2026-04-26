<?php
session_start();
require 'conexion.php';
require 'vendor/autoload.php';
require 'aes.php'; // <-- Funciones de cifrado y descifrado

use Firebase\JWT\JWT;
use Sonata\GoogleAuthenticator\GoogleQrUrl;

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $con->prepare("SELECT id, nombre, email, password, rol, mfa_enabled FROM usuarios");
    $stmt->execute();
    $stmt->bind_result($id, $nombre, $email_db, $hash, $rol, $mfa_enabled);

    $found = false;
    while ($stmt->fetch()) {
        $decrypted_email = aes_decrypt($email_db); // intenta descifrar

        // Soporta ambos tipos: cifrado (nuevo) y texto plano (viejo)
        if ($decrypted_email === $email || $email_db === $email) {
            $found = true;
            break;
        }
    }

    $stmt->close();

    if (!$found) {
        echo json_encode(["status" => "error", "mensaje" => "El usuario no existe."]);
        exit();
    }

    if (password_verify($password, $hash)) {
        $_SESSION['usuario_id'] = $id;
        $_SESSION['usuario'] = $nombre;
        $_SESSION['rol'] = $rol;

        $secret_key = "tu_clave_secreta";
        $payload = [
            "user_id" => $id,
            "nombre" => $nombre,
            "email" => $email, // email ingresado
            "rol" => $rol,
            "exp" => time() + 3600
        ];
        $token = JWT::encode($payload, $secret_key, 'HS256');

        $qr_code_url = "";
        if ($mfa_enabled) {
            $qr_code_url = GoogleQrUrl::generate($email, $mfa_secret, 'Joyería Elegancia');
        }

        echo json_encode([
            "status" => "success",
            "mensaje" => "Bienvenido, $nombre",
            "token" => $token,
            "nombre" => $nombre,
            "rol" => $rol,
            "mfa_enabled" => $mfa_enabled,
            "qr_code_url" => $qr_code_url
        ]);
    } else {
        echo json_encode(["status" => "error", "mensaje" => "Contraseña incorrecta."]);
    }

    $con->close();
}
?>
