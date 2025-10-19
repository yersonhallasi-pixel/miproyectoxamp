<?php
include('../conexion.php');
$conexionObj = new Conexion();
$conexion = $conexionObj->getLink();

// Recibir datos del formulario
$titulo = $_POST['titulo'];
$descripcion = $_POST['descripcion'];
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$imagen = null;

// Ruta base de subida
$uploadDir = realpath(__DIR__ . '/../uploads');

// Si la carpeta no existe, crearla
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Si se sube una imagen
if (!empty($_FILES['imagen']['name'])) {
    $nombreArchivo = time() . "_" . basename($_FILES["imagen"]["name"]);
    $rutaDestino = $uploadDir . "/" . $nombreArchivo;

    if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaDestino)) {
        $imagen = $nombreArchivo;
    } else {
        echo "⚠️ Error al mover la imagen al directorio de destino.";
        exit();
    }
}

// Actualizar o insertar noticia
if ($id > 0) {
    // Actualizar noticia existente
    if ($imagen) {
        $sql = "UPDATE t_news SET titulo=?, descripcion=?, imagen=? WHERE id=?";
        $stmt = $conexion->prepare($sql);
        if (!$stmt) die("Error en prepare: " . $conexion->error);
        $stmt->bind_param("sssi", $titulo, $descripcion, $imagen, $id);
    } else {
        $sql = "UPDATE t_news SET titulo=?, descripcion=? WHERE id=?";
        $stmt = $conexion->prepare($sql);
        if (!$stmt) die("Error en prepare: " . $conexion->error);
        $stmt->bind_param("ssi", $titulo, $descripcion, $id);
    }
} else {
    // Insertar nueva noticia
    if (!$imagen) {
        $imagen = "default.png"; // imagen por defecto
    }

    $sql = "INSERT INTO t_news (titulo, descripcion, imagen, fecha_publicacion, vistas)
            VALUES (?, ?, ?, NOW(), 0)";
    $stmt = $conexion->prepare($sql);
    if (!$stmt) die("Error en prepare: " . $conexion->error);
    $stmt->bind_param("sss", $titulo, $descripcion, $imagen);
}

// Ejecutar
if ($stmt->execute()) {
    header("Location: noticias_crud.php?mensaje=guardado");
    exit();
} else {
    echo "Error al guardar: " . $conexion->error;
}

$stmt->close();
$conexion->close();
?>
