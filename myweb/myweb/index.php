<?php
require_once "conexion.php";

$conexion = new Conexion();
$link = $conexion->getLink();

// Datos del visitante
$ip = $_SERVER['REMOTE_ADDR'];
$pagina = $_SERVER['PHP_SELF'];
$navegador = $_SERVER['HTTP_USER_AGENT'];
$fecha = date("Y-m-d H:i:s");

// Guardar en la base de datos
$stmt = $link->prepare("INSERT INTO visitas (ip_usuario, pagina, navegador, fecha_visita) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $ip, $pagina, $navegador, $fecha);
$stmt->execute();
$stmt->close();
?>

<?php
// ============================================
// CONEXIÓN A LA BASE DE DATOS
// ============================================
require_once("adm/script/conex.php");

// --- OBTENER BANNERS ACTIVOS PARA EL CARRUSEL ---
$cn_banner = new MySQLcn();
$sql_banner = "SELECT Titulo, Describir, Enlace, Imagen FROM banner WHERE estado = 1 ORDER BY fecha DESC";
$cn_banner->Query($sql_banner);
$banners = $cn_banner->Rows();
$cn_banner->Close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calidad de Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <!-- ============================= -->
    <!-- NAVBAR -->
    <!-- ============================= -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Calidad de Software</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="#">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="noticias.php">Noticias</a></li>
                    <li class="nav-item"><a class="nav-link" href="servicios.php">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
                    <li class="nav-item"><a class="nav-link" href="adm/index.php">Iniciar Sesión</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ============================= -->
    <!-- CARRUSEL DE BANNERS -->
    <!-- ============================= -->
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php for($i = 0; $i < count($banners); $i++): ?>
            <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="<?php echo $i; ?>" class="<?php echo $i === 0 ? 'active' : ''; ?>"></button>
            <?php endfor; ?>
        </div>
        <div class="carousel-inner">
            <?php if(!empty($banners)): ?>
                <?php foreach($banners as $index => $banner): ?>
                <div class="carousel-item <?php echo $index === 0 ? 'active' : ''; ?>" style="background-image: url('images/banner/<?php echo htmlspecialchars($banner['Imagen']); ?>'); background-size: cover; background-position: center;">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-3">
                        <h3><?php echo htmlspecialchars($banner['Titulo']); ?></h3>
                        <p><?php echo htmlspecialchars($banner['Describir']); ?></p>
                        <?php if(!empty($banner['Enlace'])): ?>
                        <a href="<?php echo htmlspecialchars($banner['Enlace']); ?>" class="btn btn-primary" target="_blank">Ver más <i class="fas fa-arrow-right ms-2"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="carousel-item active" style="background-image: url('images/banner/default.jpg'); background-size: cover;">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded-3 p-3">
                        <h3>Bienvenido a Calidad de Software</h3>
                        <p>Actualmente no hay banners activos. Visita nuestro panel para agregar uno.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>

    <!-- ============================= -->
    <!-- SECCIÓN DE NOTICIAS (HORIZONTAL) -->
    <!-- ============================= -->
    <section class="news-section py-5">
        <div class="container">
            <h2 class="text-center mb-4">📰 Últimas Noticias</h2>
            <?php
                $cn_news = new MySQLcn();
                $sql_news = "SELECT id, titulo, descripcion, imagen, fecha_publicacion 
                             FROM t_news 
                             WHERE DATE(fecha_publicacion) = CURDATE() 
                             ORDER BY fecha_publicacion DESC";
                $cn_news->Query($sql_news);
                $noticias = $cn_news->Rows();
                $cn_news->Close();

                if (empty($noticias)) {
                    $json_path = __DIR__ . "/noticias.json";
                    if (file_exists($json_path)) {
                        $json_data = file_get_contents($json_path);
                        $json_noticias = json_decode($json_data, true);
                        $noticias = $json_noticias["articles"] ?? [];
                    }
                }

                if (!empty($noticias)):
            ?>
            <div class="news-scroll d-flex overflow-auto gap-3 pb-3">
                <?php
                    $count = 0;
                    foreach ($noticias as $n):
                        if ($count >= 10) break;
                        $count++;
                        $titulo = htmlspecialchars($n['titulo'] ?? $n['title'] ?? "Sin título");
                        $descripcion = htmlspecialchars(substr($n['descripcion'] ?? $n['description'] ?? "Sin descripción", 0, 100));
                        $imagen = htmlspecialchars($n['imagen'] ?? $n['urlToImage'] ?? 'images/news/default.jpg');
                        $fecha = htmlspecialchars($n['fecha_publicacion'] ?? date('Y-m-d'));
                        $enlace = isset($n['id']) ? "ver_noticia.php?id={$n['id']}" : ($n['url'] ?? "#");
                ?>
                <div class="card shadow-sm flex-shrink-0" style="min-width: 300px; max-width: 300px;">
                    <a href="<?= $enlace ?>">
                        <img src="<?= $imagen ?>" class="card-img-top" alt="<?= $titulo ?>" style="height:160px;object-fit:cover;">
                    </a>
                    <div class="card-body d-flex flex-column">
                        <h6 class="fw-bold"><a href="<?= $enlace ?>" class="text-dark text-decoration-none"><?= $titulo ?></a></h6>
                        <p class="text-muted small mb-1"><?= date("d/m/Y", strtotime($fecha)) ?></p>
                        <p class="card-text mb-2"><?= $descripcion ?>...</p>
                        <a href="<?= $enlace ?>" class="btn btn-sm btn-primary mt-auto">Leer más</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($noticias) > 10): ?>
                <div class="text-center mt-3">
                    <a href="ver_mas_noticias.php" class="btn btn-outline-primary rounded-pill px-4">Ver más noticias</a>
                </div>
            <?php endif; ?>
            <?php else: ?>
                <p class="text-center text-muted">No hay noticias publicadas hoy ni en el archivo JSON.</p>
            <?php endif; ?>
        </div>
    </section>

    <style>
        .news-scroll::-webkit-scrollbar { height: 8px; }
        .news-scroll::-webkit-scrollbar-thumb {
            background-color: #007bff;
            border-radius: 4px;
        }
        .news-scroll::-webkit-scrollbar-track { background: #e9ecef; }
    </style>

    <!-- ============================= -->
    <!-- SECCIÓN DE LO MÁS VISTO -->
    <!-- ============================= -->
    <section class="most-viewed-section py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-4">🔥 Lo Más Visto</h2>
            <div class="row">
                <?php
                    $cn_popular = new MySQLcn();
                    $sql_popular = "SELECT id, titulo, descripcion, imagen FROM t_news ORDER BY vistas DESC LIMIT 3";
                    $cn_popular->Query($sql_popular);
                    $populares = $cn_popular->Rows();
                    $cn_popular->Close();

                    if (!empty($populares)) {
                        foreach ($populares as $noticia) {
                            echo '<div class="col-md-4 mb-4">';
                            echo '  <div class="card h-100 shadow-sm rounded-3">';
                            echo '      <a href="ver_noticia.php?id=' . $noticia['id'] . '">';
                            echo '          <img src="images/news/' . htmlspecialchars($noticia['imagen']) . '" class="card-img-top" alt="' . htmlspecialchars($noticia['titulo']) . '">';
                            echo '      </a>';
                            echo '      <div class="card-body d-flex flex-column">';
                            echo '          <h5 class="card-title"><a href="ver_noticia.php?id=' . $noticia['id'] . '" class="text-dark text-decoration-none">' . htmlspecialchars($noticia['titulo']) . '</a></h5>';
                            echo '          <p class="card-text">' . substr(htmlspecialchars($noticia['descripcion']), 0, 100) . '...</p>';
                            echo '          <a href="ver_noticia.php?id=' . $noticia['id'] . '" class="btn btn-primary mt-auto">Leer más</a>';
                            echo '      </div>';
                            echo '  </div>';
                            echo '</div>';
                        }
                    } else {
                        echo "<div class='col-12'><p class='text-center text-muted'>Aún no hay noticias populares. (👀 Simuladas próximamente)</p></div>";
                    }
                ?>
            </div>
        </div>
    </section>

    <!-- ============================= -->
    <!-- FOOTER -->
    <!-- ============================= -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>&copy; 2025 Calidad de Software. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- ============================= -->
    <!-- SCRIPTS -->
    <!-- ============================= -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
