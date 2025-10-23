<?php
session_start();
if (!isset($_SESSION['id_usuario']) || $_SESSION['rol'] != 'Voluntario') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Voluntario - Refugio de Animales</title>
    <link rel="stylesheet" href="assets/style.css?v=<?php echo time(); ?>">
    <style>
        /* 🎨 Estilo adicional para el panel */
        body {
            background-color: #f9fafb;
            font-family: "Poppins", sans-serif;
            margin: 0;
            padding: 0;
        }

        header.header-panel {
            background: #6fbf73;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 40px;
        }

        .header-panel .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }

        nav a {
            color: white;
            margin: 0 12px;
            text-decoration: none;
            font-weight: 500;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .welcome {
            text-align: center;
            padding: 50px 20px 30px;
        }

        .welcome h1 {
            color: #333;
            font-size: 2rem;
        }

        .welcome p {
            color: #666;
            font-size: 1.1rem;
        }

        .panel-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 30px;
        }

        .panel-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 300px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .panel-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        .panel-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-bottom: 3px solid #6fbf73;
        }

        .panel-card h2 {
            color: #333;
            font-size: 1.3rem;
            margin: 10px 0;
        }

        .panel-card p {
            color: #555;
            padding: 0 15px;
            font-size: 0.95rem;
        }

        .panel-card .btn {
            display: inline-block;
            background: #6fbf73;
            color: white;
            margin: 15px 0 20px;
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            transition: background 0.3s ease;
        }

        .panel-card .btn:hover {
            background: #5aa461;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <!-- 🔹 Barra de navegación uniforme -->
    <header class="header-panel">
        <div class="logo">
            🐾 Refugio de Animales
        </div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="animales.php">Animales</a>
            <a href="donaciones.php">Donaciones</a>
            <a href="solicitudes.php">Solicitudes</a>
            <a href="contacto.php">Contacto</a>
            <a href="logout.php" class="btn-logout">Cerrar sesión</a>
        </nav>
    </header>

    <!-- 💬 Bienvenida -->
    <section class="welcome">
        <h1>¡Bienvenido/a, <?= htmlspecialchars($_SESSION['nombre_usuario']); ?>! 🐶</h1>
        <p>Gracias por formar parte del refugio. Tu compromiso hace la diferencia 💖</p>
    </section>

    <!-- 🌟 Opciones del panel -->
    <div class="panel-container">
        <div class="panel-card">
            <img src="imagenes/animales.jpg" alt="Animales">
            <h2>Ver Animales</h2>
            <p>Consulta y ayuda en el cuidado o adopción de los animales disponibles.</p>
            <a href="animales.php" class="btn">Ir</a>
        </div>

        <div class="panel-card">
            <img src="imagenes/donaciones.jpg" alt="Donaciones">
            <h2>Donaciones</h2>
            <p>Registra nuevas donaciones o consulta las más recientes.</p>
            <a href="donaciones.php" class="btn">Ver Donaciones</a>
        </div>

        <div class="panel-card">
            <img src="imagenes/solicitudes.jpg" alt="Solicitudes">
            <h2>Solicitudes</h2>
            <p>Revisa y gestiona solicitudes de adopción o apoyo al refugio.</p>
            <a href="solicitudes.php" class="btn">Ver Solicitudes</a>
        </div>

        <div class="panel-card">
            <img src="imagenes/voluntarios.jpg" alt="Voluntariado">
            <h2>Mis Actividades</h2>
            <p>Lleva un registro de tus labores y reportes como voluntario.</p>
            <a href="#" class="btn">Ver Reportes</a>
        </div>
    </div>

    <!-- 🌎 Footer -->
    <footer>
        <p>🐾 Refugio de Animales - Armenia, Quindío © 2025</p>
        <p>Síguenos en 
            <a href="#" style="color:#6fbf73;">Facebook</a> |
            <a href="#" style="color:#6fbf73;">Instagram</a> |
            <a href="#" style="color:#6fbf73;">TikTok</a>
        </p>
    </footer>

</body>
</html>
