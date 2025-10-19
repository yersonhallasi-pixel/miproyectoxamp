<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noticias - Calidad de Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="../css/styles.css"> 
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Calidad de Software</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="noticias.php">Noticias</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="servicios.php">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contacto.php">Contacto</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="adm/index.php">Iniciar Sesión</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <h1 class="text-center mb-4">Noticias de Tecnología en Tiempo Real</h1>
        <div class="row">
            <?php
    // --- OBTENER NOTICIAS (desde el archivo local) ---
    $json_data = @file_get_contents('noticias.json'); // Lee el archivo local

    if ($json_data) {
        $newsData = json_decode($json_data);
        $articles = $newsData->articles ?? [];

        if (!empty($articles)) {
            foreach ($articles as $noticia) {
                $imageUrl = $noticia->urlToImage ?? '../images/banner/default.jpg'; // Usamos una imagen por defecto
                echo '<div class="col-md-4 mb-4">';
                echo '    <div class="card h-100">';
                echo '        <a href="' . htmlspecialchars($noticia->url) . '" target="_blank">';
                echo '            <img src="' . htmlspecialchars($imageUrl) . '" class="card-img-top" alt="' . htmlspecialchars($noticia->title) . '">';
                echo '        </a>';
                echo '        <div class="card-body d-flex flex-column">';
                echo '            <h5 class="card-title"><a href="' . htmlspecialchars($noticia->url) . '" target="_blank" class="text-dark text-decoration-none">' . htmlspecialchars($noticia->title) . '</a></h5>';
                echo '            <p class="card-text text-muted small">' . htmlspecialchars($noticia->source->name) . ' - ' . date("d/m/Y", strtotime($noticia->publishedAt)) . '</p>';
                echo '            <p class="card-text">' . substr(htmlspecialchars($noticia->description ?? 'No hay descripción disponible.'), 0, 150) . '...</p>';
                echo '            <a href="' . htmlspecialchars($noticia->url) . '" target="_blank" class="btn btn-primary mt-auto">Leer Noticia Completa</a>';
                echo '        </div>';
                echo '    </div>';
                echo '</div>';
            }
        } else {
            echo "<div class='col-12'><p class='text-center'>El archivo de noticias está vacío.</p></div>";
        }
    } else {
         echo "<div class='col-12'><p class='text-center text-danger'>Error: No se encontró el archivo 'noticias.json'. Asegúrate de que esté en la carpeta correcta.</p></div>";
    }
?>
        </div>
    </div>

    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>&copy; 2025 Calidad de Software. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>