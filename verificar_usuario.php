<?php
require 'conexion.php'; // Asegúrate de que este archivo tiene la conexión a tu base de datos
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['nombre'])) {
    $nombre = trim($_GET['nombre']);

    if (strlen($nombre) < 3) {
        echo json_encode(["disponible" => false, "mensaje" => "❌ El nombre debe tener al menos 3 caracteres"]);
        exit();
    }

    // Verificar si el nombre ya está en la base de datos
    $stmt = $con->prepare("SELECT id FROM usuarios WHERE nombre = ?");
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $stmt->store_result();

    // Devolver JSON con el resultado
    echo json_encode([
        "disponible" => $stmt->num_rows === 0,
        "mensaje" => $stmt->num_rows === 0 ? "✅ Nombre disponible" : "❌ Nombre en uso"
    ]);

    $stmt->close();
    $con->close();
    exit();
}

// Si el método no es GET o no se proporciona el nombre
echo json_encode(["disponible" => false, "mensaje" => "❌ Solicitud no válida"]);
exit();
