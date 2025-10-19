<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger los datos del formulario
    $nombre = strip_tags(trim($_POST["nombre"]));
    $email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
    $asunto = strip_tags(trim($_POST["asunto"]));
    $mensaje = trim($_POST["mensaje"]);

    // Validar que los campos no estén vacíos
    if (empty($nombre) || empty($asunto) || empty($mensaje) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Redirigir de vuelta con un error si algo falla
        header("Location: contacto.php?status=error");
        exit;
    }

    // --- CONFIGURACIÓN DEL CORREO ---
    $destinatario = "2022107012.est@unaj.edu.pe"; // <-- ¡IMPORTANTE! Cambia esto a tu correo real.
    $titulo_correo = "Nuevo mensaje de contacto de: $nombre";

    // Construir el cuerpo del mensaje
    $contenido_correo = "Nombre: $nombre\n";
    $contenido_correo .= "Email: $email\n\n";
    $contenido_correo .= "Mensaje:\n$mensaje\n";

    // Construir las cabeceras
    $cabeceras = "From: $nombre <$email>";

    // Enviar el correo
    if (mail($destinatario, $titulo_correo, $contenido_correo, $cabeceras)) {
        // Si se envió con éxito, redirigir con un mensaje de éxito
        header("Location: contacto.php?status=success");
    } else {
        // Si falló, redirigir con un error
        header("Location: contacto.php?status=error_send");
    }

} else {
    // Si alguien intenta acceder al archivo directamente
    header("Location: contacto.php");
}
?>