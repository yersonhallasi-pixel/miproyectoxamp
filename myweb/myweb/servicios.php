<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Servicios - Calidad de Software</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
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
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="noticias.php">Noticias</a></li>
                    <li class="nav-item"><a class="nav-link active" href="servicios.php">Servicios</a></li>
                    <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
                    <li class="nav-item"><a class="nav-link" href="adm/index.php">Iniciar Sesión</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="page-header">
        <div class="container text-center">
            <h1>Nuestros Servicios</h1>
            <p class="lead">Soluciones de software diseñadas a medida del gusto del cliente ga</p>
        </div>
    </header>

    <div class="container py-5">
        <div class="row text-center">

            <a href="servicio-desarrollo.php" class="col-md-4 mb-4 text-decoration-none">
                <div class="card h-100 shadow-sm service-card">
                    <div class="card-body">
                        <div class="icon-circle">
                            <i class="fas fa-code fa-3x"></i>
                        </div>
                        <h3 class="card-title mt-4">Desarrollo a Medida</h3>
                        <p class="card-text">Creamos aplicaciones web y de escritorio personalizadas que se adaptan perfectamente a las necesidades de tu empresa, optimizando procesos y mejorando la eficiencia.</p>
                    </div>
                </div>
            </a>

            <a href="servicio-consultoria.php" class="col-md-4 mb-4 text-decoration-none">
                <div class="card h-100 shadow-sm service-card">
                    <div class="card-body">
                        <div class="icon-circle">
                            <i class="fas fa-chalkboard-teacher fa-3x"></i>
                        </div>
                        <h3 class="card-title mt-4">Consultoría Tecnológica</h3>
                        <p class="card-text">Te asesoramos en la selección e implementación de las mejores tecnologías para tu proyecto, asegurando una arquitectura robusta, escalable y segura.</p>
                    </div>
                </div>
            </a>

            <a href="servicio-soporte.php" class="col-md-4 mb-4 text-decoration-none">
                <div class="card h-100 shadow-sm service-card">
                    <div class="card-body">
                        <div class="icon-circle">
                            <i class="fas fa-headset fa-3x"></i>
                        </div>
                        <h3 class="card-title mt-4">Soporte y Mantenimiento</h3>
                        <p class="card-text">Ofrecemos planes de soporte continuo para garantizar que tus aplicaciones funcionen sin interrupciones, con actualizaciones y monitoreo constante.</p>
                    </div>
                </div>
            </a>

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