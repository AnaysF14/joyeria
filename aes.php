<?php
// Debe tener exactamente 16, 24 o 32 caracteres para AES-128, 192 o 256 bits
define('AES_KEY', 'clave-secreta-1234567890123456'); 
define('AES_IV', '1234567890123456'); // Debe ser de 16 caracteres exactos

function aes_encrypt($data) {
    return base64_encode(openssl_encrypt($data, 'AES-256-CBC', AES_KEY, 0, AES_IV));
}

function aes_decrypt($data) {
    return openssl_decrypt(base64_decode($data), 'AES-256-CBC', AES_KEY, 0, AES_IV);
}
?>
