<?php
$directorio = "archivos_cifrados";
$archivos = [];

if (is_dir($directorio)) {
    $lista = scandir($directorio);
    foreach ($lista as $archivo) {
        if ($archivo !== "." && $archivo !== "..") {
            $archivos[] = $archivo;
        }
    }
}

echo json_encode($archivos);
