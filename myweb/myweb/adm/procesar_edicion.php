<?php
session_start();

// BLOQUE DE SEGURIDAD
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}
if ($_SESSION['idGrupo'] != 1) {
    header("Location: user.php");
    exit();
}

// Incluir la clase de conexión y crear objeto
include '../conexion.php';
$conexionObj = new Conexion();
$conexion = $conexionObj->getLink();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $usuario = $_POST['usuario'];
    $correo = $_POST['correo'];
    $grupoId = intval($_POST['grupo']);

    // Preparar la consulta
    $stmt = $conexion->prepare("UPDATE usuarios SET users = ?, email = ?, grupoId = ? WHERE usersId = ?");
    if (!$stmt) {
        die("Error en prepare: " . $conexion->error);
    }

    // Asociar parámetros
    $stmt->bind_param("ssii", $usuario, $correo, $grupoId, $id);

    // Ejecutar
    if ($stmt->execute()) {
        header("Location: manejo_usuarios.php?status=actualizacion_exitosa");
    } else {
        header("Location: manejo_usuarios.php?status=error_actualizacion");
    }

    $stmt->close();
    $conexion->close();
} else {
    header("Location: manejo_usuarios.php");
    exit();
}
?>
