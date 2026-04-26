<?php
require 'vendor/autoload.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

function verificarRol($roles) {
    if (!isset($_SESSION['usuario']) || !in_array($_SESSION['rol'], $roles)) {
        header("Location: index.php");
        exit();
    }
}

function verificarToken() {
    $secret_key = "tu_clave_secreta"; // La misma clave usada para generar el token

    if (!isset($_SERVER['HTTP_AUTHORIZATION'])) {
        header('HTTP/1.1 401 Unauthorized');
        exit();
    }

    $auth_header = $_SERVER['HTTP_AUTHORIZATION'];
    $token = str_replace('Bearer ', '', $auth_header);

    try {
        $decoded = JWT::decode($token, new Key($secret_key, 'HS256'));
        return $decoded;
    } catch (Exception $e) {
        header('HTTP/1.1 401 Unauthorized');
        exit();
    }
}
?>