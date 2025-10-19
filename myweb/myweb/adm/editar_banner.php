<?php
session_start();
require_once("script/conex.php");

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$cn = new MySQLcn();
$conexion = $cn->GetLink();

$id = $_GET['id'] ?? null;
$banner = null;

// Si se envía un ID, obtener datos para editar
if ($id) {
    $stmt = $conexion->prepare("SELECT * FROM banner WHERE idBanner=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $banner = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title><?= $id ? 'Editar Banner' : 'Nuevo Banner' ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3><?= $id ? 'Editar Banner' : 'Nuevo Banner' ?></h3>

    <form action="procesar_banner.php" method="POST" enctype="multipart/form-data">
        <!-- Campo oculto solo si es edición -->
        <?php if ($id): ?>
            <input type="hidden" name="idBanner" value="<?= $banner['idBanner'] ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Título</label>
            <input type="text" class="form-control" name="titulo" 
                   value="<?= htmlspecialchars($banner['Titulo'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Descripción</label>
            <textarea class="form-control" name="descripcion" required><?= htmlspecialchars($banner['Describir'] ?? '') ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Enlace</label>
            <input type="text" class="form-control" name="enlace" 
                   value="<?= htmlspecialchars($banner['Enlace'] ?? '') ?>">
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" name="estado" id="estado" 
                   <?= !empty($banner['estado']) ? 'checked' : '' ?>>
            <label for="estado" class="form-check-label">Activo</label>
        </div>

        <div class="mb-3">
            <label class="form-label">Imagen</label><br>
            <?php if (!empty($banner['Imagen'])): ?>
                <img src="../imagenes/<?= htmlspecialchars($banner['Imagen']) ?>" width="200" class="mb-2"><br>
            <?php endif; ?>
            <input type="file" name="imagen" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $id ? 'Guardar cambios' : 'Registrar Banner' ?>
        </button>
        <a href="banner_crud.php" class="btn btn-secondary">Volver</a>
    </form>
</div>

</body>
</html>
