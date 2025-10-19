<?php
require_once("adm/script/conex.php");

// Conexión a la base de datos
$cn_news = new MySQLcn();

// Obtener más noticias (puedes ajustar el número si deseas)
$sql_news = "SELECT id, titulo, descripcion, imagen, fecha_publicacion 
             FROM t_news 
             ORDER BY fecha_publicacion DESC 
             LIMIT 9";
$cn_news->Query($sql_news);
$noticias = $cn_news->Rows();
$cn_news->Close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Más Noticias - Calidad de Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h2 class="text-center mb-4">Más Noticias</h2>
        <div class="row">
            <?php
            if (!empty($noticias)) {
                foreach ($noticias as $noticia) {
                    echo '<div class="col-md-4 mb-4">';
                    echo '  <div class="card h-100 shadow-sm rounded-3">';
                    echo '      <a href="ver_noticia.php?id=' . $noticia['id'] . '">';
                    echo '          <img src="images/news/' . htmlspecialchars($noticia['imagen']) . '" class="card-img-top" alt="' . htmlspecialchars($noticia['titulo']) . '">';
                    echo '      </a>';
                    echo '      <div class="card-body d-flex flex-column">';
                    echo '          <h5 class="card-title">' . htmlspecialchars($noticia['titulo']) . '</h5>';
                    echo '          <p class="card-text text-muted small">' . date("d/m/Y", strtotime($noticia['fecha_publicacion'])) . '</p>';
                    echo '          <p class="card-text">' . substr(htmlspecialchars($noticia['descripcion']), 0, 100) . '...</p>';
                    echo '          <a href="ver_noticia.php?id=' . $noticia['id'] . '" class="btn btn-primary mt-auto">Leer más</a>';
                    echo '      </div>';
                    echo '  </div>';
                    echo '</div>';
                }
            } else {
                echo "<div class='col-12 text-center'><p>No hay más noticias disponibles.</p></div>";
            }
            ?>
        </div>
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Volver al inicio</a>
        </div>
    </div>
</body>
</html>
