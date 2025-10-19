<?php
// Conexión a la base de datos
$servername = "localhost";
$username = "root";   
$password = "";       
$dbname = "myweb";    

$link = new mysqli($servername, $username, $password, $dbname);

if ($link->connect_error) {
    die("Conexión fallida: " . $link->connect_error);
}

$sql = "SELECT * FROM visitas ORDER BY id DESC";
$result = $link->query($sql);

if (!$result) {
    die("Error en la consulta: " . $link->error);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Registro de Visitas</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
<h1 class="mb-4">Registro de Visitas</h1>

<?php if ($result->num_rows > 0): ?>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>IP</th>
<th>Página</th>
<th>Navegador</th>
<th>Fecha</th>
</tr>
</thead>
<tbody>
<?php 
$timezone = new DateTimeZone('America/Lima'); // zona horaria Perú
while ($fila = $result->fetch_assoc()): 
    $fecha = new DateTime($fila['fecha_visita']);
    $fecha->setTimezone($timezone); // ajustar a Lima
?>
<tr>
<td><?= $fila['id'] ?></td>
<td><?= htmlspecialchars($fila['ip_usuario']) ?></td>
<td><?= htmlspecialchars($fila['pagina']) ?></td>
<td><?= htmlspecialchars($fila['navegador']) ?></td>
<td><?= $fecha->format('d-m-Y H:i') ?></td> <!-- Formato: DD-MM-YYYY HH:MM -->
</tr>
<?php endwhile; ?>
</tbody>
</table>
<?php else: ?>
<p>No hay visitas registradas.</p>
<?php endif; ?>

</body>
</html>

<?php
$link->close();
?>
