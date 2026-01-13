<?php
// conexion.php
// Version 0.8
// Conexion a base de datos MySQL

$host = "localhost";
$user = "lisi3310";
$pass = "Luis123";
$db   = "lisi3310";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexion: " . $conn->connect_error);
}
?>
