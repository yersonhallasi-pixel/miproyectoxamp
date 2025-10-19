<?php
session_start();

// Función para verificar el CAPTCHA
function fnComprueba() {
    return isset($_SESSION['key'], $_POST['clave']) && md5($_POST['clave']) === $_SESSION['key'];
}

// Si ya está logueado, redirigir al panel
if (isset($_SESSION['login'])) {
    header("Location: user.php");
    exit();
}

// Procesar formulario de login
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validar CAPTCHA
    if (!fnComprueba()) {
        $mensaje = urlencode("El texto de la imagen es incorrecto");
        header("Location: index.php?mensaje=$mensaje");
        exit();
    }

    require_once("script/conex.php");
    $cn = new MySQLcn();
    $conexion = $cn->GetLink();

    // Limpieza de entrada
    $login_usuario = trim(htmlspecialchars($_POST['users']));
    $pass_ingresada = trim($_POST['pass']);

    $sql = "SELECT usersId, grupoId, nombres, clave, nivel FROM usuarios WHERE users = ? AND estado = 1 LIMIT 1";
    $stmt = $conexion->prepare($sql);

    if (!$stmt) {
        die("Error en la consulta SQL: " . $conexion->error);
    }

    $stmt->bind_param("s", $login_usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $data = $resultado->fetch_assoc();

        if (password_verify($pass_ingresada, $data['clave'])) {
            // Regenerar ID de sesión para evitar hijacking
            session_regenerate_id(true);

            // Guardar variables de sesión
            $_SESSION["idUser"]  = $data['usersId'];
            $_SESSION["idGrupo"] = $data['grupoId'];
            $_SESSION["login"]   = $login_usuario;
            $_SESSION["nivel"]   = $data['nivel'];  // Aquí controlaremos si es root o usuario normal
            $_SESSION["nombre"]  = $data['nombres'];
            $_SESSION["hora"]    = date("Y-m-d H:i:s");

            // Redirigir al panel
            header("Location: user.php");
            exit();
        }
    }

    // Si llega aquí, login falló
    $mensaje = urlencode("Usuario o Contraseña Incorrectos");
    header("Location: index.php?mensaje=$mensaje");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>
