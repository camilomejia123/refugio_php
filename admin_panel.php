<?php
session_start();

// 🔐 Verificar si el usuario tiene rol de Admin
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] !== 'Admin') {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador - Refugio de Animales</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="static/style/style.css">
</head>
<body>

    <!-- 🌈 ENCABEZADO -->
    <header class="header-principal">
        <div class="logo">
            🐾 <span>Refugio de Animales</span>
        </div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="animales.php">Animales</a>
            <a href="solicitudes.php">Solicitudes</a>
            <a href="donaciones.php">Donaciones</a>
            <a href="usuarios.php">Usuarios</a>
            <a href="logout.php" class="btn-logout">Cerrar sesión</a>
        </nav>
    </header>

    <!-- 👑 PANEL DE ADMINISTRACIÓN -->
    <section class="panel-admin">
        <div class="panel-contenido">
            <h1>👑 Panel de Administración</h1>
            <h2>Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre_usuario']); ?> 🐾</h2>
            <p>Desde aquí puedes gestionar las secciones principales del refugio.</p>

            <div class="panel-opciones">
                <div class="panel-card">
                    <h3>📋 Solicitudes de Adopción</h3>
                    <p>Revisa y aprueba las solicitudes enviadas por los adoptantes.</p>
                    <a href="solicitudes.php" class="btn">Gestionar Solicitudes</a>
                </div>

                <div class="panel-card">
                    <h3>🐶 Animales Disponibles</h3>
                    <p>Agrega nuevos animales o actualiza su información.</p>
                    <a href="animales.php" class="btn">Ver Animales</a>
                </div>

                <div class="panel-card">
                    <h3>💰 Donaciones</h3>
                    <p>Consulta las donaciones recibidas y su estado.</p>
                    <a href="donaciones.php" class="btn">Ver Donaciones</a>
                </div>

                <div class="panel-card">
                    <h3>👥 Usuarios Registrados</h3>
                    <p>Administra las cuentas de usuarios y voluntarios.</p>
                    <a href="usuarios.php" class="btn">Gestionar Usuarios</a>
                </div>
            </div>
        </div>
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
