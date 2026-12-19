<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $puntos = intval($_POST["puntos"] ?? 0);

    if ($nombre !== "") {
        $stmt = $conn->prepare("INSERT INTO registros (nombre, puntos) VALUES (?, ?)");
        $stmt->bind_param("si", $nombre, $puntos);
        $stmt->execute();
        $stmt->close();
    }
}

$conn->close();
header("Location: index.php");
exit;
?>
