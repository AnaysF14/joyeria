<?php
require 'conexion.php';
require 'aes.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Cambia el ID por el de un usuario que tenga el correo cifrado
$usuario_id = 1;

$stmt = $con->prepare("SELECT email FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$stmt->bind_result($email_cifrado);
$stmt->fetch();
$stmt->close();

$con->close();

echo "<h3>Correo cifrado:</h3>";
echo "<p>$email_cifrado</p>";

$correo_descifrado = aes_decrypt($email_cifrado);

echo "<h3>Correo descifrado:</h3>";
echo "<p>$correo_descifrado</p>";
