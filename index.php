<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

include "conexion.php";
$resultado = $conn->query("SELECT numero, nombre, puntos FROM registros ORDER BY numero ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema de Puntos - Administrar</title>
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
      max-width: 820px;
    }

    .barra-superior {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 16px;
      flex-wrap: wrap;
      gap: 10px;
    }

    .barra-superior h1 {
      font-size: 20px;
      color: #1e293b;
      margin: 0;
    }

    .acciones-superior {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .usuario-activo {
      font-size: 13px;
      color: #475569;
    }

    .enlace-vista, .btn-logout {
      text-decoration: none;
      padding: 8px 14px;
      border-radius: 4px;
      font-size: 13px;
      font-weight: bold;
      color: #ffffff;
    }

    .enlace-vista {
      background-color: #0f172a;
    }

    .enlace-vista:hover {
      background-color: #334155;
    }

    .btn-logout {
      background-color: #dc2626;
    }

    .btn-logout:hover {
      background-color: #b91c1c;
    }

    .form-agregar {
      background-color: #ffffff;
      padding: 15px 20px;
      border-radius: 6px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .form-agregar input {
      padding: 10px;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
      font-size: 14px;
    }

    .form-agregar input[name="nombre"] {
      flex: 2;
      min-width: 180px;
    }

    .form-agregar input[name="puntos"] {
      flex: 1;
      min-width: 120px;
    }

    .btn-agregar {
      background-color: #2563eb;
      color: #ffffff;
      border: none;
      padding: 10px 18px;
      border-radius: 4px;
      font-weight: bold;
      cursor: pointer;
    }

    .btn-agregar:hover {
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
      padding: 12px 15px;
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

    .input-numero {
      width: 75px;
      padding: 6px;
      text-align: center;
      border: 1px solid #cbd5e1;
      border-radius: 4px;
    }

    .btn-sumar, .btn-restar {
      border: none;
      color: #ffffff;
      padding: 7px 12px;
      border-radius: 4px;
      cursor: pointer;
      font-weight: bold;
    }

    .btn-sumar {
      background-color: #16a34a;
    }

    .btn-sumar:hover {
      background-color: #15803d;
    }

    .btn-restar {
      background-color: #dc2626;
    }

    .btn-restar:hover {
      background-color: #b91c1c;
    }
  </style>
</head>
<body>

  <div class="contenedor">
    <div class="barra-superior">
      <h1>Panel de Administración</h1>
      <div class="acciones-superior">
        <span class="usuario-activo">👤 <?php echo htmlspecialchars($_SESSION["usuario"]); ?></span>
        <a href="ver.php" class="enlace-vista">Ver tabla pública</a>
        <a href="logout.php" class="btn-logout">Cerrar sesión</a>
      </div>
    </div>

    <!-- Formulario para insertar nuevos registros -->
    <form class="form-agregar" action="agregar.php" method="POST">
      <input type="text" name="nombre" placeholder="Nombre" required>
      <input type="number" name="puntos" placeholder="Puntos iniciales" value="0" required>
      <button type="submit" class="btn-agregar">+ Agregar registro</button>
    </form>

    <!-- Tabla conectada a MySQL -->
    <table>
      <thead>
        <tr>
          <th>numero</th>
          <th>nombre</th>
          <th>puntos</th>
          <th>números</th>
          <th>suma</th>
          <th>resta</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
          <tr>
            <form action="actualizar.php" method="POST">
              <td>
                <?php echo $fila["numero"]; ?>
                <input type="hidden" name="numero" value="<?php echo $fila["numero"]; ?>">
              </td>
              <td><?php echo htmlspecialchars($fila["nombre"]); ?></td>
              <td><strong><?php echo $fila["puntos"]; ?></strong></td>
              <td>
                <input type="number" name="cantidad" class="input-numero" placeholder="0" required>
              </td>
              <td>
                <button type="submit" name="accion" value="sumar" class="btn-sumar">+ Sumar</button>
              </td>
              <td>
                <button type="submit" name="accion" value="restar" class="btn-restar">- Restar</button>
              </td>
            </form>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

</body>
</html>
<?php $conn->close(); ?>
