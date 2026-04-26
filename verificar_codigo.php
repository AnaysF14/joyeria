<?php
session_start();
require 'conexion.php';
require 'vendor/autoload.php';

use Sonata\GoogleAuthenticator\GoogleAuthenticator;

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo = trim($_POST['codigo']);
    $user_id = $_SESSION['usuario_id'];

    $stmt = $con->prepare("SELECT mfa_secret FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($mfa_secret);
        $stmt->fetch();

        $g = new GoogleAuthenticator();
        if ($g->checkCode($mfa_secret, $codigo)) {
            echo json_encode(["success" => true, "redirect" => "index.php"]);
        } else {
            echo json_encode(["success" => false, "message" => "Código incorrecto."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Usuario no encontrado."]);
    }

    $stmt->close();
    $con->close();
}
?>