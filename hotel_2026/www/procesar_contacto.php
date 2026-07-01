<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $email = $conexion->real_escape_string($_POST['email']);
    $mensaje_texto = $conexion->real_escape_string($_POST['mensaje']);

    $sql = "INSERT INTO contacto (nombre, email, mensaje) VALUES ('$nombre', '$email', '$mensaje_texto')";

    if ($conexion->query($sql) === TRUE) {
        $mensaje = "¡Gracias por escribirnos! Te responderemos pronto.";
    } else {
        $mensaje = "Error al enviar el mensaje: " . $conexion->error;
    }
} else {
    $mensaje = "Método no permitido.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Contacto - Hotel Paraíso</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<section class="mensaje-resultado">
    <h2><?php echo htmlspecialchars($mensaje); ?></h2>
    <a href="index.php" class="btn">Volver al inicio</a>
</section>
</body>
</html>
