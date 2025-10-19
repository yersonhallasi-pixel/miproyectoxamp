<a href="editar_noticia.php" class="btn btn-primary" style="margin-bottom:15px;">
➕ Agregar Nueva Noticia
</a>
<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("location:login.php");
    exit();
}
require_once("script/conex.php");
$cn = new MySQLcn();
$conexion = $cn->GetLink();

// Consultar noticias
$sql = "SELECT * FROM t_news ORDER BY fecha_publicacion DESC";
$result = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Noticias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="fas fa-newspaper me-2"></i>Gestión de Noticias</h3>
        <a href="editar_noticia.php" class="btn btn-primary"><i class="fas fa-plus-circle me-2"></i>Nueva Noticia</a>
    </div>

    <table class="table table-striped table-bordered align-middle">
        <thead class="table-primary">
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descripción</th>
                <th>Imagen</th>
                <th>Fecha Publicación</th>
                <th>Vistas</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['titulo']) ?></td>
                <td><?= htmlspecialchars($row['descripcion']) ?></td>
                <td><img src="../uploads/<?= htmlspecialchars($row['imagen']) ?>" width="100"></td>
                <td><?= $row['fecha_publicacion'] ?></td>
                <td><?= $row['vistas'] ?></td>
                <td>
                    <a href="editar_noticia.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                    <a href="eliminar.php?tipo=noticia&id=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta noticia?');"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
