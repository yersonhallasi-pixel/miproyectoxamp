<?php
session_start();
include("../conexion.php"); // Ajusta la ruta si tu archivo de conexión está en otro lugar

// Verifica sesión
if(!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Banners</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fas fa-image me-2"></i>Gestión de Banners</h3>
        <a href="user.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Volver</a>
    </div>

    <a href="editar_banner.php" class="btn btn-success mb-3">
        <i class="fas fa-plus me-2"></i>Nuevo Banner
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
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
        <?php
        $result = mysqli_query($conexion, "SELECT * FROM banner ORDER BY idBanner DESC");
        while($row = mysqli_fetch_assoc($result)):
        ?>
            <tr>
                <td><?= $row['idBanner'] ?></td>
                <td><?= htmlspecialchars($row['Titulo']) ?></td>
                <td><?= htmlspecialchars($row['Describir']) ?></td>
                <td><img src="../uploads/<?= $row['Imagen'] ?>" width="100"></td>
                <td><?= $row['estado'] ? 'Activo' : 'Inactivo' ?></td>
                <td><?= $row['fecha'] ?></td>
                <td>
                    <a href="editar_banner.php?id=<?= $row['idBanner'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <a href="eliminar.php?tabla=banner&id=<?= $row['idBanner'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro de eliminar este banner?');"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>
