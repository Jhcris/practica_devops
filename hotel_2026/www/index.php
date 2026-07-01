<?php require_once "conexion.php"; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hotel Paraíso</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <nav class="navbar">
        <div class="logo">Hotel <span>Paraíso</span></div>
        <ul class="nav-links" id="navLinks">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#habitaciones">Habitaciones</a></li>
            <li><a href="#servicios">Servicios</a></li>
            <li><a href="#reservar">Reservar</a></li>
            <li><a href="#contacto">Contacto</a></li>
        </ul>
        <button class="menu-toggle" id="menuToggle">☰</button>
    </nav>
</header>

<section id="inicio" class="hero">
    <div class="hero-content">
        <h1>Bienvenido al Hotel Paraíso</h1>
        <p>Descanso, confort y una vista que enamora.</p>
        <a href="#habitaciones" class="btn">Ver Habitaciones</a>
    </div>
</section>

<section id="habitaciones" class="habitaciones">
    <h2>Nuestras Habitaciones</h2>
    <div class="grid-habitaciones">
        <?php
        $sql = "SELECT * FROM habitaciones WHERE disponible = 1";
        $resultado = $conexion->query($sql);

        if ($resultado && $resultado->num_rows > 0) {
            while ($hab = $resultado->fetch_assoc()) {
                echo '<div class="card-habitacion">';
                echo '<img src="' . htmlspecialchars($hab['imagen']) . '" alt="' . htmlspecialchars($hab['nombre']) . '" onerror="this.src=\'img/placeholder.jpg\'">';
                echo '<div class="card-body">';
                echo '<h3>' . htmlspecialchars($hab['nombre']) . '</h3>';
                echo '<p>' . htmlspecialchars($hab['descripcion']) . '</p>';
                echo '<p class="capacidad">Capacidad: ' . htmlspecialchars($hab['capacidad']) . ' personas</p>';
                echo '<p class="precio">$' . number_format($hab['precio'], 2) . ' / noche</p>';
                echo '<a href="#reservar" class="btn-small">Reservar</a>';
                echo '</div></div>';
            }
        } else {
            echo '<p>No hay habitaciones disponibles por el momento.</p>';
        }
        ?>
    </div>
</section>

<section id="servicios" class="servicios">
    <h2>Servicios del Hotel</h2>
    <div class="grid-servicios">
        <div class="servicio"><h3>🍽️ Restaurante</h3><p>Gastronomía local e internacional las 24 horas.</p></div>
        <div class="servicio"><h3>🏊 Piscina</h3><p>Piscina climatizada con vista panorámica.</p></div>
        <div class="servicio"><h3>📶 WiFi Gratis</h3><p>Internet de alta velocidad en todo el hotel.</p></div>
        <div class="servicio"><h3>🚗 Estacionamiento</h3><p>Parqueo privado y seguro para huéspedes.</p></div>
    </div>
</section>

<section id="reservar" class="reservar">
    <h2>Reserva tu habitación</h2>
    <form action="procesar_reserva.php" method="POST" class="formulario">
        <label>Habitación</label>
        <select name="id_habitacion" required>
            <?php
            $resultado2 = $conexion->query("SELECT id, nombre FROM habitaciones WHERE disponible = 1");
            while ($h = $resultado2->fetch_assoc()) {
                echo '<option value="' . $h['id'] . '">' . htmlspecialchars($h['nombre']) . '</option>';
            }
            ?>
        </select>

        <label>Nombre completo</label>
        <input type="text" name="nombre_cliente" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Teléfono</label>
        <input type="tel" name="telefono">

        <label>Fecha de entrada</label>
        <input type="date" name="fecha_entrada" required>

        <label>Fecha de salida</label>
        <input type="date" name="fecha_salida" required>

        <button type="submit" class="btn">Confirmar Reserva</button>
    </form>
</section>

<section id="contacto" class="contacto">
    <h2>Contáctanos</h2>
    <form action="procesar_contacto.php" method="POST" class="formulario">
        <label>Nombre</label>
        <input type="text" name="nombre" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <label>Mensaje</label>
        <textarea name="mensaje" rows="4" required></textarea>
        <button type="submit" class="btn">Enviar Mensaje</button>
    </form>
</section>

<footer class="footer">
    <p>&copy; 2026 Hotel Paraíso. Todos los derechos reservados.</p>
</footer>

<script src="js/script.js"></script>
</body>
</html>
