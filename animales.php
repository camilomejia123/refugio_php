<?php
include("conexion.php");
session_start();

// Consultar animales disponibles
$query = "SELECT * FROM animales WHERE estado = 'Disponible'";
$result = $conn->query($query);

// Detectar rol de usuario
$rol = isset($_SESSION['rol']) ? $_SESSION['rol'] : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>🐾 Animales en Adopción | Refugio</title>
    <link rel="stylesheet" href="static/style/style.css">
</head>
<body class="page-dark">

    <!-- 🐾 HEADER -->
    <header class="header">
        <div class="logo">
            🐾 <span>Refugio de Animales</span>
        </div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="animales.php" class="active">Animales</a>
            <a href="donaciones.php">Donaciones</a>

            <?php if ($rol === 'Admin'): ?>
                <a href="solicitudes.php">Solicitudes</a>
                <a href="admin_panel.php">Panel Admin</a>
            <?php elseif ($rol === 'Voluntario'): ?>
                <a href="voluntario_panel.php">Panel Voluntario</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['id_usuario'])): ?>
                <a href="logout.php" class="btn-logout">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- 🐶 HERO -->
    <section class="hero fadeIn">
        <div class="hero-content">
            <h1>🐶 Adopta, no compres 💚</h1>
            <p>Conoce a nuestros peluditos que buscan un hogar lleno de amor y cuidado.</p>
            <a href="#lista" class="btn-hero">Ver Animales</a>
        </div>
        <div class="hero-img">
            <img src="static/images/hero-pets.png" alt="Animales felices" onerror="this.src='static/images/default.jpg'">
        </div>
    </section>

    <!-- 🐾 LISTA DE ANIMALES -->
    <main id="lista" class="main-content">
        <h2 class="section-title">Amigos Disponibles 🐾</h2>

        <!-- 🔹 BOTÓN PARA AGREGAR ANIMAL (solo Admin o Cliente) -->
        <?php if ($rol === 'Admin' || $rol === 'Cliente'): ?>
            <div class="agregar-animal">
                <a href="agregar_animal.php" class="btn-agregar">➕ Registrar Nuevo Animal</a>
            </div>
        <?php endif; ?>

        <div class="grid-animales">
            <?php if ($result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="card-animal popIn">
                        <img src="<?= htmlspecialchars('static/images/' . basename($row['foto'] ?: 'default.jpg')); ?>" 
                             alt="Foto de <?= htmlspecialchars($row['nombre']); ?>" 
                             onerror="this.src='static/images/default.jpg'">
                        <div class="card-body">
                            <h3><?= htmlspecialchars($row['nombre']); ?></h3>
                            <ul>
                                <li><strong>Especie:</strong> <?= htmlspecialchars($row['especie']); ?></li>
                                <li><strong>Raza:</strong> <?= $row['raza'] ?: 'Desconocida'; ?></li>
                                <li><strong>Edad:</strong> <?= $row['edad'] ? $row['edad'].' años' : 'Sin especificar'; ?></li>
                                <li><strong>Sexo:</strong> <?= htmlspecialchars($row['sexo']); ?></li>
                                <li><strong>Tamaño:</strong> <?= htmlspecialchars($row['tamaño']); ?></li>
                            </ul>
                            <p class="descripcion"><?= nl2br(htmlspecialchars($row['descripcion'])); ?></p>

                            <!-- 🏡 BOTONES SEGÚN EL ROL -->
                            <div class="acciones">
                                <?php if ($rol === 'Admin'): ?>
                                    <a href="editar_animal.php?id=<?= $row['id_animal']; ?>" class="btn-editar">✏️ Editar</a>
                                    <a href="eliminar_animal.php?id=<?= $row['id_animal']; ?>" 
                                       class="btn-eliminar" 
                                       onclick="return confirm('¿Seguro que deseas eliminar este animal?');">🗑️ Eliminar</a>
                                <?php endif; ?>

                                <?php if ($rol === 'Admin' || $rol === 'Cliente' || $rol === 'Voluntario'): ?>
                                    <a href="adoptar.php?id=<?= $row['id_animal']; ?>" class="btn-adoptar">Adoptar 🏡</a>
                                <?php else: ?>
                                    <a href="login.php" class="btn-login">Inicia sesión para adoptar 🐾</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-animals fadeIn">Actualmente no hay animales disponibles 😢</p>
            <?php endif; ?>
        </div>
    </main>

    <!-- 🐾 FOOTER -->
    <footer class="footer fadeUp">
        <p>Refugio de Animales © <?= date('Y'); ?> — Amor por cada huella 🐾</p>
    </footer>

</body>
</html>
