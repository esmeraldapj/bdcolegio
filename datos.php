<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "mysql-jimesme.alwaysdata.net";
$username   = "jimesme";
$password   = "esme2008";
$database   = "jimesme_colegio";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
  die("<div class='alert alert-danger'>Error de conexión: " . $conn->connect_error . "</div>");
}

$sql = "SELECT * FROM personas LIMIT 100";
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Listado de Estudiantes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f0f4f8;
    }
    .table-container {
      margin-top: 50px;
    }
    .panel {
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }
  </style>
</head>
<body>

  <div class="container table-container">
    <div class="panel panel-default">
      <h2 class="text-center text-primary">Listado de Estudiantes</h2>
      <table class="table table-bordered table-hover">
        <thead class="bg-primary text-white">
          <tr class="text-center">
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Ciudad</th>
            <th>Promedio</th>
            <th>Correo</th>
          </tr>
        </thead>
        <tbody>
          <?php
          if ($resultado && $resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
              echo "<tr>
                      <td>{$fila['id']}</td>
                      <td>{$fila['nombre']}</td>
                      <td>{$fila['apellido']}</td>
                      <td>{$fila['ciudad']}</td>
                      <td>{$fila['promedio']}</td>
                      <td>{$fila['correo']}</td>
                    </tr>";
            }
          } else {
            echo "<tr><td colspan='6' class='text-center text-muted'>No hay registros disponibles</td></tr>";
          }
          $conn->close();
          ?>
        </tbody>
      </table>
      <div class="text-center">
        <a href="index.html" class="btn btn-default">Regresar al inicio</a>
      </div>
    </div>
  </div>

  <footer class="text-center" style="margin-top: 50px; padding: 15px; background-color: #337ab7; color: white;">
    Proyecto Colegio — Base de datos en AlwaysData
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/jquery@1.12.4/dist/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
</body>
</html>