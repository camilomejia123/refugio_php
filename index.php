<?php
session_start();
include("conexion.php");

// Consultar animales disponibles
$query = "SELECT * FROM animales WHERE estado = 'Disponible' LIMIT 6";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refugio de Animales - Inicio</title>
    <link rel="stylesheet" href="static/style/style.css">
</head>
<body>

    <!-- 🌈 ENCABEZADO -->
    <header class="header-principal">
        <div class="logo">
            🐾 <span>Refugio de Animales</span>
        </div>
        <nav>
            <a href="index.php" class="active">Inicio</a>
            <a href="animales.php">Adoptar</a>
            <a href="donaciones.php">Donaciones</a>
            <a href="testimonios.php">Testimonios</a>
            <a href="contacto.php">Contacto</a>

            <?php if (isset($_SESSION['rol'])): ?>
                <?php if ($_SESSION['rol'] == 'Admin'): ?>
                    <a href="panel_admin.php">Panel Admin</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-logout">Cerrar sesión (<?= htmlspecialchars($_SESSION['nombre_usuario']) ?>)</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Iniciar sesión</a>
                <a href="registro.php" class="btn-register">Registrarse</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- 🐶 SECCIÓN PRINCIPAL -->
    <section class="hero">
        <div class="hero-content">
            <h1>Adopta, no compres ❤️</h1>
            <p>Brinda una segunda oportunidad a un amigo peludo. Cada adopción salva una vida.</p>
            <a href="animales.php" class="btn">Ver Animales en Adopción</a>
        </div>
        <div class="hero-img">
            <img src="imagenes/perrosfelices.jpg" alt="Perros felices" loading="lazy">
        </div>
    </section>

    <!-- 🐕 SECCIÓN DE INFORMACIÓN -->
    <section class="sobre-nosotros">
        <h2>Sobre Nosotros</h2>
        <div class="contenido">
            <img src="imagenes/refugio.jpg" alt="Nuestro refugio" loading="lazy">
            <div class="texto">
                <p>Somos un refugio ubicado en <strong>Armenia, Quindío</strong>, comprometido con rescatar, cuidar y encontrar un hogar para animales en situación de abandono. 🏡</p>
                <p>Nuestro equipo de voluntarios trabaja día y noche para brindarles atención médica, alimentación y mucho amor a cada uno de nuestros peludos.</p>
                <p>Con tu ayuda, podemos seguir cambiando vidas.</p>
                <a href="donaciones.php" class="btn">Apóyanos con una Donación</a>
            </div>
        </div>
    </section>

    <!-- 🐾 ANIMALES DESTACADOS -->
    <section class="animales-destacados">
        <h2>🐾 Algunos de Nuestros Amigos 🐾</h2>
        <div class="lista-animales">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="animal">
                    <img src="imagenes/<?php echo $row['foto']; ?>" alt="<?php echo $row['nombre']; ?>">
                    <h3><?php echo $row['nombre']; ?></h3>
                    <p><strong>Especie:</strong> <?php echo $row['especie']; ?></p>
                    <p><strong>Edad:</strong> <?php echo $row['edad'] ?: 'Desconocida'; ?> años</p>
                    <a class="btn-adoptar" href="adoptar.php?id=<?php echo $row['id_animal']; ?>">Adoptar</a>
                </div>
            <?php } ?>
        </div>
        <a href="animales.php" class="btn-vermas">Ver más animales</a>
    </section>

    <!-- 💖 VOLUNTARIADO -->
    <section class="voluntariado">
        <div class="contenido">
            <h2>¿Quieres ser Voluntario?</h2>
            <p>Únete a nuestro equipo y ayúdanos a mejorar la vida de cientos de animales. No necesitas experiencia, solo amor y compromiso.</p>
            <a href="registro.php" class="btn">Únete al Equipo</a>
        </div>
        <img src="imagenes/voluntarios.jpg" alt="Voluntarios ayudando" loading="lazy">
    </section>

    <!-- 🐕 GALERÍA -->
    <section class="galeria">
        <h2>Momentos Felices 🐕✨</h2>
        <div class="imagenes-galeria">
            <img src="imagenes/foto1.jpg" alt="Adopción feliz" loading="lazy">
            <img src="imagenes/foto2.jpg" alt="Perrito rescatado" loading="lazy">
            <img src="imagenes/foto3.jpg" alt="Voluntarios alimentando" loading="lazy">
            <img src="imagenes/foto4.jpg" alt="Gato descansando" loading="lazy">
            <img src="imagenes/foto5.jpg" alt="Día de adopción" loading="lazy">
            <img src="imagenes/foto6.jpg" alt="Cuidado animal" loading="lazy">
        </div>
    </section>

    <!-- 📞 CONTACTO RÁPIDO -->
    <section class="contacto-rapido">
        <h2>¿Tienes dudas? Contáctanos 📨</h2>
        <p>📍 Km 3 Vía Armenia | 📞 7465111 | ✉️ <a href="mailto:info@refugio.com">info@refugio.com</a></p>
        <a href="contacto.php" class="btn">Ir al Formulario de Contacto</a>
    </section>

    <!-- 🌎 PIE DE PÁGINA -->
    <footer class="footer">
        <p>🐾 Refugio de Animales - Armenia, Quindío © 2025</p>
        <p>Síguenos en:
            <a href="#">Facebook</a> |
            <a href="#">Instagram</a> |
            <a href="#">TikTok</a>
        </p>
    </footer>

</body>
</html>
