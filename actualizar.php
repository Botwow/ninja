<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $numero = intval($_POST["numero"] ?? 0);
    $cantidad = intval($_POST["cantidad"] ?? 0);
    $accion = $_POST["accion"] ?? "";

    if ($numero > 0 && $cantidad !== 0) {
        if ($accion === "sumar") {
            $stmt = $conn->prepare("UPDATE registros SET puntos = puntos + ? WHERE numero = ?");
        } elseif ($accion === "restar") {
            $stmt = $conn->prepare("UPDATE registros SET puntos = puntos - ? WHERE numero = ?");
        }

        if (isset($stmt)) {
            $stmt->bind_param("ii", $cantidad, $numero);
            $stmt->execute();
            $stmt->close();
        }
    }
}

$conn->close();
header("Location: index.php");
exit;
?>
