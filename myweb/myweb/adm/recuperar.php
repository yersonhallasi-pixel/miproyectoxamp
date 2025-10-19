<?php
include("script/conex.php");

$mensaje = "";

// Crear la conexión usando la clase
$db = new MySQLcn();
$conexion = $db->GetLink();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario']);

    // Evitar inyección SQL
    $usuario = mysqli_real_escape_string($conexion, $usuario);

    $sql = "SELECT users, email, clave FROM usuarios WHERE users='$usuario' LIMIT 1";
    $res = mysqli_query($conexion, $sql);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $mensaje  = "Usuario encontrado: <strong>" . $row['users'] . "</strong><br>";
        $mensaje .= "Email registrado: " . $row['email'] . "<br>";
        $mensaje .= "⚠️ La contraseña guardada en BD (MD5): <code>" . $row['clave'] . "</code><br>";
        $mensaje .= "Nota: No se puede recuperar el texto original, solo restablecer.";
    } else {
        $mensaje = "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Recuperar Contraseña</title>
</head>
<body>
    <h2>Recuperar Contraseña</h2>
    <form method="post">
        Usuario: <input type="text" name="usuario" required><br>
        <button type="submit">Recuperar</button>
    </form>
    <p><?php echo $mensaje; ?></p>
    <a href="login.php">Volver al login</a>
</body>
</html>
