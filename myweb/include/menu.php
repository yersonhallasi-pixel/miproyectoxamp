<?php
// Detecta qué página está actualmente activa para resaltarla en el menú
$pagina_actual = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Calidad de Software</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?php if($pagina_actual == 'index.php') echo 'active'; ?>" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if($pagina_actual == 'noticias.php') echo 'active'; ?>" href="noticias.php">Noticias</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if($pagina_actual == 'servicios.php') echo 'active'; ?>" href="servicios.php">Servicios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php if($pagina_actual == 'contacto.php') echo 'active'; ?>" href="contacto.php">Contacto</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="adm/index.php">Iniciar Sesión</a>
                </li>
            </ul>
        </div>
    </div>
</nav>