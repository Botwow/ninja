<?php
$host = "localhost";
$usuario = "root";       // Por defecto en XAMPP es 'root'
$contrasena = "";        // Por defecto en XAMPP va vacía
$base_datos = "sistema_puntos";

$conn = new mysqli($host, $usuario, $contrasena, $base_datos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
