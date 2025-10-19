<?php
session_start();

// ==================================================================
// BLOQUE DE SEGURIDAD: SOLO PARA ADMINISTRADORES
// ==================================================================
if (!isset($_SESSION['login'])) {
    header("Location: login.php?mensaje=" . urlencode("Debes iniciar sesión para acceder"));
    exit();
}

if ($_SESSION['idGrupo'] != 1) {
    $_SESSION['mensaje'] = "No tienes permiso para acceder a esta página.";
    $_SESSION['tipo_mensaje'] = "danger";
    header("Location: user.php");
    exit();
}
// ==================================================================

// Incluir la clase de conexión
include '../conexion.php';

// Crear objeto de conexión y obtener el link mysqli
$conexionObj = new Conexion();
$conexion = $conexionObj->getLink();

// Consulta SQL
$sql = "SELECT usersId, users, email, grupoId FROM usuarios";
$resultado = $conexion->query($sql);

// Verificación por si la consulta falla
if (!$resultado) {
    die("Error en la consulta SQL: " . $conexion->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Manejo de Usuarios</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        a { text-decoration: none; color: #007bff; margin-right: 10px; }
        .btn-crear { display: inline-block; padding: 10px; background: #28a745; color: white; margin-bottom: 15px; border-radius: 5px; text-decoration: none; }
    </style>
</head>
<body>
    <h1>Panel de Manejo de Usuarios</h1>

    <a href="registro.php" class="btn-crear">Crear Nuevo Usuario</a>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Usuario</th>
                <th>Correo</th>
                <th>Grupo ID</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $contador = 1; 
            if ($resultado->num_rows > 0): 
                while($fila = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?= $contador; ?></td>
                        <td><?= htmlspecialchars($fila['users']); ?></td>
                        <td><?= htmlspecialchars($fila['email']); ?></td>
                        <td><?= htmlspecialchars($fila['grupoId']); ?></td>
                        <td>
                            <a href="editar_usuario.php?id=<?= $fila['usersId']; ?>">Editar</a> |
                            <a href="borrar_usuario.php?id=<?= $fila['usersId']; ?>" onclick="return confirm('¿Estás seguro de que quieres borrar a este usuario?');">Borrar</a>
                        </td>
                    </tr>
                    <?php $contador++; ?>
                <?php endwhile; 
            else: ?>
                <tr>
                    <td colspan="5">No se encontraron usuarios.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

<?php
// Cerrar conexión
$conexion->close();
?>
