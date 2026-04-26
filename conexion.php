<?php
$host="localhost";
$port=3306;
$user="root";
$password="061213";
$dbname="joyeria";

$con = new mysqli($host, $user, $password, $dbname, $port);

if ($con->connect_error) {
    die("Error en la conexión: " . $con->connect_error);
}
?>
