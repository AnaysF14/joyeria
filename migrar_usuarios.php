<?php
require 'conexion.php';
require 'aes.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Opcional: añade esta columna si quieres marcar usuarios migrados
// ALTER TABLE usuarios ADD migrado TINYINT(1) DEFAULT 0;

$sql = "SELECT id, email, password FROM usuarios";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    while ($user = $result->fetch_assoc()) {
        $id = $user['id'];
        $email = $user['email'];
        $password = $user['password'];

        // 1️⃣ Si el email NO está cifrado aún
        $esCifrado = base64_decode($email, true) !== false;
        if (!$esCifrado) {
            $email_cifrado = aes_encrypt($email);
            $stmt = $con->prepare("UPDATE usuarios SET email = ? WHERE id = ?");
            $stmt->bind_param("si", $email_cifrado, $id);
            $stmt->execute();
            $stmt->close();
            echo "Correo del usuario #$id cifrado<br>";
        }

        // 2️⃣ Si la contraseña NO está hasheada con password_hash (bcrypt empieza con $2y$)
        if (strpos($password, '$2y$') !== 0) {
            $password_hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $con->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $password_hash, $id);
            $stmt->execute();
            $stmt->close();
            echo "Contraseña del usuario #$id rehasheada<br>";
        }

        // Opcional: marcar como migrado
        /*
        $stmt = $con->prepare("UPDATE usuarios SET migrado = 1 WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        */
    }
} else {
    echo "No hay usuarios para migrar.";
}

$con->close();
