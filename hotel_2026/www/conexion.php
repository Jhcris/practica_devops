<?php
// Datos de conexión (el host es el nombre del servicio en docker-compose: "db")
$host = "db";
$usuario = "root";
$password = "root";
$base_datos = "hotel";

$conexion = new mysqli($host, $usuario, $password, $base_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$conexion->set_charset("utf8mb4");
?>
