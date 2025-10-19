<?php
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conexion = mysqli_connect("localhost", "root", "", "myweb");
    if (!$conexion) {
        die("❌ Error de conexión: " . mysqli_connect_error());
    }

    $nombres = mysqli_real_escape_string($conexion, $_POST['nombres']);
    $usuario = mysqli_real_escape_string($conexion, $_POST['usuario']);
    $clave   = mysqli_real_escape_string($conexion, $_POST['clave']);
    $email   = mysqli_real_escape_string($conexion, $_POST['email']);

    // --- MEJORA DE SEGURIDAD ---
    // Usamos password_hash() en lugar de md5(). Es mucho más seguro.
    $clave_hash = password_hash($clave, PASSWORD_DEFAULT);

    // El nivel se asigna como '2' (usuario normal) por defecto.
    $nivel_defecto = 2;

    // Query de inserción con sentencias preparadas para máxima seguridad
    $sql = "INSERT INTO usuarios (grupoId, nombres, users, clave, nivel, estado, email, fechaCreada) VALUES (?, ?, ?, ?, ?, 1, ?, NOW())";

    $stmt = mysqli_prepare($conexion, $sql);
    $grupoId = 1; // Asumimos que el grupo por defecto es 1
    mysqli_stmt_bind_param($stmt, "isssis", $grupoId, $nombres, $usuario, $clave_hash, $nivel_defecto, $email);

    if (mysqli_stmt_execute($stmt)) {
        $mensaje = "✅ ¡Usuario registrado! Ahora puede iniciar sesión.";
    } else {
        $mensaje = "❌ Error al registrar el usuario: " . mysqli_error($conexion);
    }
    mysqli_close($conexion);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login-style.css"> </head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-lg-5 mx-auto">
                <div class="form-login">
                    <h1 class="text-center mb-4">Registro</h1>
                    <form method="post" action="registro.php">
                        <div class="mb-3">
                            <input type="text" name="nombres" class="form-control" placeholder="Nombre completo" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="usuario" class="form-control" placeholder="Nombre de usuario" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="clave" class="form-control" placeholder="Contraseña" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Correo electrónico" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Crear Cuenta</button>
                        </div>
                    </form>
                    
                    <?php if (!empty($mensaje)): ?>
                        <div class="alert mt-3 <?php echo strpos($mensaje, '✅') !== false ? 'alert-success' : 'alert-danger'; ?>">
                            <?php echo $mensaje; ?>
                        </div>
                    <?php endif; ?>

                    <div class="text-center mt-3">
                        <a href="index.php" class="text-white">¿Ya tienes una cuenta? Inicia sesión</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>