<?php
require __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

define("JWT_SECRET", $_ENV['JWT_SECRET'] ?? 'NO DEFINIDO');

var_dump(getenv("JWT_SECRET"));
var_dump($_ENV['JWT_SECRET']);
var_dump($_SERVER['JWT_SECRET']);
exit;

?>
