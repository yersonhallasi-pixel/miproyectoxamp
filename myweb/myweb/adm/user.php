<?php
// =====================================
// VERSION MEJORADA - PANEL DE CONTROL
// =====================================
session_start();

// Verificar sesión
if (!isset($_SESSION['login'])) {
    header("location:login.php");
    exit();
}

// Validar expiración de sesión (3 horas aprox)
$fecGuar = $_SESSION["hora"];
$ahora = date("Y-n-j H:i:s");
$tiempoTrans = (strtotime($ahora) - strtotime($fecGuar));

if ($tiempoTrans >= 10800) { // 3 horas = 10800 seg
    session_destroy();
    header("Location: login.php");
    exit();
} else {
    $_SESSION["hora"] = $ahora;
}

// Variables ocultas de sesión
$idweb = "<input type='hidden' name='idweb' id='idweb' value='" . $_SESSION["idGrupo"] . "' />";
$iduser = "<input type='hidden' name='iduser' id='iduser' value='" . $_SESSION["idUser"] . "' />";
$idnivel = "<input type='hidden' name='idnivel' id='idnivel' value='" . $_SESSION["nivel"] . "' />";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Control</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .preview-image { max-width: 300px; max-height: 300px; margin-top: 10px; }
        .upload-area {
            border: 2px dashed #ccc; border-radius: 5px; padding: 20px;
            text-align: center; cursor: pointer; transition: border-color 0.3s ease;
        }
        .upload-area:hover { border-color: #0d6efd; }
        .navbar { margin-bottom: 2rem; }
        .user-info { color: white; margin-right: 1rem; }
    </style>
</head>
<body>

<!-- ===================== ALERTAS ===================== -->
<div class="container mt-3">
<?php if (isset($_SESSION['mensaje'])): ?>
    <?php $alert = $_SESSION['tipo_mensaje'] === 'success' ? 'alert-success' : 'alert-danger'; ?>
    <div class="alert <?= $alert ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['mensaje']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); ?>
<?php endif; ?>
</div>

<!-- ===================== NAVBAR ===================== -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="#">Panel de Control</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="user-info">
                        <i class="fas fa-user me-2"></i><?= $_SESSION["nombre"]; ?>
                    </span>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-cog me-2"></i>Opciones
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="../index.php"><i class="fas fa-home me-2"></i>Página Principal</a></li>
                        <li><a class="dropdown-item" href="banner_crud.php"><i class="fas fa-images me-2"></i>Administrar Banners</a></li>
                        <li><a class="dropdown-item" href="noticias_crud.php"><i class="fas fa-newspaper me-2"></i>Administrar Noticias</a></li>
                        
                        <?php if ($_SESSION['idGrupo'] == 1): ?>
                        <li><a class="dropdown-item" href="manejo_usuarios.php"><i class="fas fa-users-cog me-2"></i>Administrar Usuarios</a></li>
                        <?php endif; ?>

                        <li><a class="dropdown-item" href="cambiar_password.php"><i class="fas fa-key me-2"></i>Cambiar Contraseña</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ===================== CONTENIDO PRINCIPAL ===================== -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-upload me-2"></i>Subir Nueva Imagen</h4>
                </div>
                <div class="card-body">
                    <form action="procesar_imagen.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control" id="titulo" name="titulo" required>
                        </div>

                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="link" class="form-label">Link</label>
                            <input type="text" class="form-control" id="link" name="link" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Imagen</label>
                            <div class="upload-area" id="uploadArea">
                                <i class="fas fa-cloud-upload-alt fa-3x mb-3"></i>
                                <p class="mb-0">Arrastra y suelta una imagen aquí o haz clic para seleccionar</p>
                                <input type="file" class="d-none" id="imagen" name="imagen" accept="image/*" required>
                            </div>
                            <div id="preview" class="text-center mt-3"></div>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="estado" name="estado">
                            <label class="form-check-label" for="estado">Activo</label>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-2"></i>Subir Imagen</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const uploadArea = document.getElementById('uploadArea');
const fileInput = document.getElementById('imagen');
const preview = document.getElementById('preview');

uploadArea.addEventListener('click', () => fileInput.click());
uploadArea.addEventListener('dragover', (e) => { e.preventDefault(); uploadArea.style.borderColor = '#0d6efd'; });
uploadArea.addEventListener('dragleave', () => uploadArea.style.borderColor = '#ccc');
uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.borderColor = '#ccc';
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        fileInput.files = e.dataTransfer.files;
        showPreview(file);
    }
});
fileInput.addEventListener('change', (e) => { if (e.target.files[0]) showPreview(e.target.files[0]); });

function showPreview(file) {
    const reader = new FileReader();
    reader.onload = (e) => {
        preview.innerHTML = `<img src="${e.target.result}" class="preview-image img-thumbnail" alt="Vista previa">`;
    };
    reader.readAsDataURL(file);
}
</script>
</body>
</html>
