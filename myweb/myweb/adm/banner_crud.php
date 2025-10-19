<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:login.php");
    exit();
}
require_once("script/conex.php");
$cn = new MySQLcn();
$conexion = $cn->GetLink();

// Consultar banners
$sql = "SELECT * FROM banner ORDER BY fecha DESC";
$result = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Banners</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>


<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="fas fa-image me-2"></i>Gestión de Banners</h3>
        <a href="editar_banner.php" class="btn btn-primary"><i class="fas fa-plus-circle me-2"></i>Nuevo Banner</a>
    </div>

    <table class="table table-striped table-bordered align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Imagen</th>
                <th>Estado</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['idBanner'] ?></td>
                <td><?= htmlspecialchars($row['Titulo']) ?></td>
                <td><?= htmlspecialchars($row['Describir']) ?></td>
                <td><img src="../uploads/<?= htmlspecialchars($row['Imagen']) ?>" width="100"></td>
                <td><?= $row['estado'] ? 'Activo' : 'Inactivo' ?></td>
                <td><?= $row['fecha'] ?></td>
                <td>
                    <a href="editar_banner.php?id=<?= $row['idBanner'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <a href="eliminar.php?tipo=banner&id=<?= $row['idBanner'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar este banner?');"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
