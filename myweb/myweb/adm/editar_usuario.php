<?php
session_start();

// Bloque de seguridad: solo admin
if (!isset($_SESSION['login']) || $_SESSION['idGrupo'] != 1) {
    header("Location: login.php");
    exit();
}

include '../conexion.php';
$conexionObj = new Conexion();
$conexion = $conexionObj->getLink();

// Obtenemos el ID del usuario desde la URL
if (!isset($_GET['id'])) {
    die("ID de usuario no especificado.");
}
$id = intval($_GET['id']); // importante sanitizar

// Consulta para obtener los datos del usuario
$sql = "SELECT usersId, users, email, grupoId FROM usuarios WHERE usersId = $id";
$resultado = $conexion->query($sql);

if (!$resultado || $resultado->num_rows == 0) {
    die("Usuario no encontrado.");
}

$usuario = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        label { display: block; margin-top: 10px; }
        input, select { padding: 5px; width: 300px; margin-top: 5px; }
        button { margin-top: 15px; padding: 8px 15px; background: #28a745; color: white; border: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Editar Usuario: <?= htmlspecialchars($usuario['users']) ?></h1>

    <form action="procesar_edicion.php" method="post">
        <input type="hidden" name="id" value="<?= $usuario['usersId'] ?>">

        <label for="usuario">Nombre de Usuario:</label>
        <input type="text" id="usuario" name="usuario" value="<?= htmlspecialchars($usuario['users']) ?>" required>

        <label for="correo">Correo:</label>
        <input type="email" id="correo" name="correo" value="<?= htmlspecialchars($usuario['email']) ?>" required>

        <label for="grupo">Grupo (ID):</label>
        <input type="text" id="grupo" name="grupo" value="<?= htmlspecialchars($usuario['grupoId']) ?>" required>

        <button type="submit">Actualizar Usuario</button>
    </form>
</body>
</html>

<?php
$conexion->close();
?>
