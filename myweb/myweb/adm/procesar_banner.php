<?php
session_start();
require_once("script/conex.php");

$cn = new MySQLcn();
$conexion = $cn->GetLink();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $enlace = $_POST['enlace'] ?? '';
    $estado = isset($_POST['estado']) ? 1 : 0;
    $id = $_POST['idBanner'] ?? null;
    $userId = $_SESSION['idUser'];
    $fecha = date("Y-m-d H:i:s");

    // Subida de imagen
    $nombre_imagen = "";
    if (!empty($_FILES['imagen']['name'])) {
        $nombre_imagen = time() . "_" . basename($_FILES['imagen']['name']);
        $ruta = "../imagenes/" . $nombre_imagen;
        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);
    }

    if ($id) {
        // Editar banner existente
        $sql = "UPDATE banner SET Titulo=?, Describir=?, Enlace=?, estado=?, fecha=?";
        if ($nombre_imagen != "") $sql .= ", Imagen=?";
        $sql .= " WHERE idBanner=?";
        $stmt = $conexion->prepare($sql);
        if ($nombre_imagen != "") {
            $stmt->bind_param("sssissi", $titulo, $descripcion, $enlace, $estado, $fecha, $nombre_imagen, $id);
        } else {
            $stmt->bind_param("sssisi", $titulo, $descripcion, $enlace, $estado, $fecha, $id);
        }
    } else {
        // Nuevo banner
        $sql = "INSERT INTO banner (usersId, Titulo, Describir, Enlace, Imagen, estado, fecha)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("issssis", $userId, $titulo, $descripcion, $enlace, $nombre_imagen, $estado, $fecha);
    }

    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "✅ Banner guardado correctamente.";
        $_SESSION['tipo_mensaje'] = "success";
    } else {
        $_SESSION['mensaje'] = "❌ Error al guardar el banner.";
        $_SESSION['tipo_mensaje'] = "error";
    }

    header("Location: user.php");
    exit();
}
?>
