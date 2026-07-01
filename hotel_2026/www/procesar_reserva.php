<?php
require_once "conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_habitacion = intval($_POST['id_habitacion']);
    $nombre_cliente = $conexion->real_escape_string($_POST['nombre_cliente']);
    $email = $conexion->real_escape_string($_POST['email']);
    $telefono = $conexion->real_escape_string($_POST['telefono']);
    $fecha_entrada = $conexion->real_escape_string($_POST['fecha_entrada']);
    $fecha_salida = $conexion->real_escape_string($_POST['fecha_salida']);

    $sql = "INSERT INTO reservas (id_habitacion, nombre_cliente, email, telefono, fecha_entrada, fecha_salida)
            VALUES ('$id_habitacion', '$nombre_cliente', '$email', '$telefono', '$fecha_entrada', '$fecha_salida')";

    if ($conexion->query($sql) === TRUE) {
        $mensaje = "¡Reserva realizada con éxito! Nos pondremos en contacto pronto.";
    } else {
        $mensaje = "Error al procesar la reserva: " . $conexion->error;
    }
} else {
    $mensaje = "Método no permitido.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reserva - Hotel Paraíso</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<section class="mensaje-resultado">
    <h2><?php echo htmlspecialchars($mensaje); ?></h2>
    <a href="index.php" class="btn">Volver al inicio</a>
</section>
</body>
</html>
