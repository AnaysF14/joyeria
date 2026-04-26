<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

require 'conexion.php';

if (!isset($_GET['nombre'])) {
    echo json_encode(["error" => "❌ Falta el parámetro 'nombre'"]);
    exit();
}

$nombre = trim($_GET['nombre']);

if (strlen($nombre) < 3) {
    echo json_encode(["disponible" => false, "mensaje" => "❌ Debe tener al menos 3 caracteres"]);
    exit();
}

if (!$con) {
    echo json_encode(["error" => "❌ Error de conexión a la base de datos"]);
    exit();
}

// Consulta segura
$stmt = $con->prepare("SELECT COUNT(*) FROM usuarios WHERE nombre = ?");
if (!$stmt) {
    echo json_encode(["error" => "❌ Error en la consulta SQL"]);
    exit();
}

$stmt->bind_param("s", $nombre);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

$disponible = ($count == 0);

echo json_encode([
    "disponible" => $disponible,
    "mensaje" => $disponible ? "✅ Nombre disponible" : "❌ Nombre en uso"
]);
exit();
?>
