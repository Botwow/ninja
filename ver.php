<?php
include "conexion.php";
$resultado = $conn->query("SELECT numero, nombre, puntos FROM registros ORDER BY numero ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tabla de Puntos (Solo Lectura)</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 40px 20px;
      margin: 0;
    }

    .contenedor {
      width: 100%;
      max-width: 600px;
    }

    .barra-superior {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 16px;
      gap: 10px;
      flex-wrap: wrap;
    }

    .barra-superior h1 {
      font-size: 20px;
      color: #1e293b;
      margin: 0;
    }

    .acciones {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .badge-lectura {
      background-color: #e2e8f0;
      color: #475569;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
    }

    .enlace-admin {
      background-color: #2563eb;
      color: #ffffff;
      text-decoration: none;
      padding: 6px 12px;
      border-radius: 4px;
      font-size: 12px;
      font-weight: bold;
    }

    .enlace-admin:hover {
      background-color: #1d4ed8;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: #ffffff;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      border-radius: 6px;
      overflow: hidden;
    }

    th, td {
      padding: 14px 18px;
      text-align: center;
      border-bottom: 1px solid #e0e0e0;
    }

    th {
      background-color: #2563eb;
      color: #ffffff;
      text-transform: capitalize;
    }

    td:nth-child(2) {
      text-align: left;
    }

    tbody tr:nth-child(even) {
      background-color: #f8fafc;
    }

    tbody tr:hover {
      background-color: #eff6ff;
    }
  </style>
</head>
<body>

  <div class="contenedor">
    <div class="barra-superior">
      <h1>Tabla de Puntos</h1>
      <div class="acciones">
        <span class="badge-lectura">Solo lectura</span>
        <a href="login.php" class="enlace-admin">Administrar</a>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th>numero</th>
          <th>nombre</th>
          <th>puntos</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
          <tr>
            <td><?php echo $fila["numero"]; ?></td>
            <td><?php echo htmlspecialchars($fila["nombre"]); ?></td>
            <td><strong><?php echo $fila["puntos"]; ?></strong></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
<?php $conn->close(); ?>
