<?php
session_start();

// Si ya inició sesión, redirigir al panel de edición
if (isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

include "conexion.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST["usuario"] ?? "");
    $pass = $_POST["password"] ?? "";

    if ($user !== "" && $pass !== "") {
        $stmt = $conn->prepare("SELECT id, usuario, password FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($fila = $resultado->fetch_assoc()) {
            if (password_verify($pass, $fila["password"])) {
                session_regenerate_id(true);
                $_SESSION["usuario"] = $fila["usuario"];
                header("Location: index.php");
                exit;
            }
        }
        $stmt->close();
        $error = "Usuario o contraseña incorrectos.";
    } else {
        $error = "Por favor, completa ambos campos.";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar Sesión - Sistema de Puntos</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 20px;
      box-sizing: border-box;
    }

    .card {
      background-color: #ffffff;
      padding: 32px 28px;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 380px;
    }

    .card h1 {
      margin: 0 0 8px 0;
      font-size: 22px;
      color: #1e293b;
      text-align: center;
    }

    .card p.subtitulo {
      margin: 0 0 24px 0;
      font-size: 14px;
      color: #64748b;
      text-align: center;
    }

    .campo {
      margin-bottom: 16px;
    }

    .campo label {
      display: block;
      font-size: 14px;
      font-weight: bold;
      color: #334155;
      margin-bottom: 6px;
    }

    .campo input {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
      font-size: 14px;
      box-sizing: border-box;
    }

    .campo input:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }

    .btn-login {
      width: 100%;
      background-color: #2563eb;
      color: #ffffff;
      border: none;
      padding: 11px;
      border-radius: 4px;
      font-size: 15px;
      font-weight: bold;
      cursor: pointer;
      margin-top: 6px;
    }

    .btn-login:hover {
      background-color: #1d4ed8;
    }

    .error {
      background-color: #fef2f2;
      color: #b91c1c;
      border: 1px solid #fecaca;
      padding: 10px 12px;
      border-radius: 4px;
      font-size: 13px;
      margin-bottom: 16px;
      text-align: center;
    }

    .enlace-volver {
      display: block;
      text-align: center;
      margin-top: 18px;
      font-size: 13px;
      color: #2563eb;
      text-decoration: none;
    }

    .enlace-volver:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="card">
    <h1>Acceso al Panel</h1>
    <p class="subtitulo">Inicia sesión para editar los puntos</p>

    <?php if ($error !== ""): ?>
      <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST">
      <div class="campo">
        <label for="usuario">Usuario</label>
        <input type="text" id="usuario" name="usuario" placeholder="Ingresa tu usuario" required autofocus>
      </div>
      <div class="campo">
        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña" required>
      </div>
      <button type="submit" class="btn-login">Entrar</button>
    </form>

    <a href="ver.php" class="enlace-volver">← Ir a la tabla pública (solo lectura)</a>
  </div>

</body>
</html>
