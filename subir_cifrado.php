<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_FILES["archivo"])) {
        $nombre = basename($_FILES["archivo"]["name"]);
        $destino = "archivos_cifrados/" . $nombre;

        if (!is_dir("archivos_cifrados")) {
            mkdir("archivos_cifrados", 0777, true);
        }

        if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $destino)) {
            echo json_encode(["status" => "success", "message" => "Archivo subido correctamente."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Error al mover el archivo."]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "No se recibió archivo."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido."]);
}
