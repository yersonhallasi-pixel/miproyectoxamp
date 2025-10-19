<?php
include('../conexion.php');
$conexionObj = new Conexion();
$conexion = $conexionObj->getLink();

// Inicializamos noticia vacía
$noticia = [
    'id' => '',
    'titulo' => '',
    'descripcion' => '',
    'imagen' => '',
    'fecha_publicacion' => '',
    'vistas' => 0
];

// Si hay un ID, cargamos la noticia existente
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $res = $conexion->query("SELECT * FROM t_news WHERE id = $id LIMIT 1");
    if ($res && $res->num_rows > 0) {
        $noticia = $res->fetch_assoc();
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $noticia['id'] ? 'Editar Noticia' : 'Agregar Noticia' ?></title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <div class="container">
        <h2><?= $noticia['id'] ? '✏️ Editar Noticia' : '📰 Agregar Nueva Noticia' ?></h2>
        <form action="procesar_noticia.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $noticia['id'] ?>">

            <label>Título:</label>
            <input type="text" name="titulo" required value="<?= htmlspecialchars($noticia['titulo']) ?>">

            <label>Descripción:</label>
            <textarea name="descripcion" required><?= htmlspecialchars($noticia['descripcion']) ?></textarea>

            <label>Imagen:</label>
            <?php if ($noticia['imagen']): ?>
                <img src="../uploads/<?= htmlspecialchars($noticia['imagen']) ?>" width="150"><br>
            <?php endif; ?>
            <input type="file" name="imagen">

            <button type="submit" name="guardar" class="btn btn-success">💾 Guardar</button>
            <a href="noticias_crud.php" class="btn btn-secondary">⬅️ Volver</a>
        </form>
    </div>
</body>
</html>

<?php
$conexion->close();
?>
