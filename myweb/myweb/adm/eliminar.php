<?php
include('../conexion.php');
$conexionObj = new Conexion();
$conexion = $conexionObj->getLink();

if (isset($_GET['tipo']) && isset($_GET['id'])) {
    $tipo = $_GET['tipo'];
    $id = intval($_GET['id']); // sanitizar ID

    // Validar tipo de tabla permitido
    if ($tipo === 'banner') {
        $tabla = 'banner';
        $columnaId = 'idBanner';
    } elseif ($tipo === 'noticia') {
        $tabla = 't_news';
        $columnaId = 'idBanner'; // ajusta según tu columna real
    } else {
        die("❌ Tipo no válido.");
    }

    // Preparar la sentencia SQL segura
    $stmt = $conexion->prepare("DELETE FROM $tabla WHERE $columnaId = ?");
    if (!$stmt) {
        die("⚠️ Error al preparar la consulta: " . $conexion->error);
    }

    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: {$tipo}_crud.php?mensaje=eliminado");
        exit;
    } else {
        die("⚠️ Error al ejecutar la consulta: " . $stmt->error);
    }

    $stmt->close();
    $conexion->close();
} else {
    die("⚠️ Faltan parámetros.");
}
?>
