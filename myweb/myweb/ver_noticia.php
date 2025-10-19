<?php
// Incluimos la conexión directa (sin clases)
require_once("adm/script/conex.php");

// Validar que exista el ID de la noticia en la URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = intval($_GET['id']);

// Incrementar vistas
$conexion->query("UPDATE t_news SET vistas = vistas + 1 WHERE id = $id");

// Obtener los datos de la noticia
$sql = "SELECT titulo, descripcion, imagen, fecha_publicacion FROM t_news WHERE id = $id";
$result = $conexion->query($sql);

if ($result->num_rows === 0) {
    header('Location: index.php');
    exit();
}

$noticia = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($noticia['titulo']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- 🟢 NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Calidad de Software</a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="index.php">Inicio</a>
        </div>
    </div>
</nav>

<!-- 🔵 CONTENIDO -->
<div class="container my-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="mb-3"><?php echo htmlspecialchars($noticia['titulo']); ?></h1>
            <p class="text-muted">📅 Publicado el <?php echo date("d/m/Y", strtotime($noticia['fecha_publicacion'])); ?></p>
            <hr>
            
            <?php if (!empty($noticia['imagen'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($noticia['imagen']); ?>" 
                     class="img-fluid rounded mb-4" 
                     alt="<?php echo htmlspecialchars($noticia['titulo']); ?>">
            <?php endif; ?>

            <p style="font-size: 1.1rem; line-height: 1.7;">
                <?php echo nl2br(htmlspecialchars($noticia['descripcion'])); ?>
            </p>
        </div>
    </div>
</div>

<!-- ⚫ FOOTER -->
<footer class="bg-dark text-white text-center py-4">
    <p>&copy; 2025 Calidad de Software. Todos los derechos reservados.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
