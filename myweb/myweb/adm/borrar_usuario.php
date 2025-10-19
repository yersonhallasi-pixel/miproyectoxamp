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

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitizar ID

    // Preparar consulta
    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE usersId = ?");
    if (!$stmt) {
        die("Error en prepare: " . $conexion->error);
    }

    $stmt->bind_param("i", $id); // "i" = integer

    if ($stmt->execute()) {
        header("Location: manejo_usuarios.php?status=borrado_exitoso");
    } else {
        header("Location: manejo_usuarios.php?status=error_borrado");
    }

    $stmt->close();
    $conexion->close();
} else {
    header("Location: manejo_usuarios.php");
    exit();
}
?>
