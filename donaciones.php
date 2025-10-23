<?php
session_start();
include("conexion.php");

// ✅ Solo permitir acceso a clientes y admins
if (!isset($_SESSION['id_usuario']) || !in_array($_SESSION['rol'], ['Admin', 'Cliente'])) {
    header("Location: login.php");
    exit;
}

// Obtener todas las donaciones
$query = "SELECT * FROM donaciones ORDER BY fecha_donacion DESC";
$result = $conn->query($query);

// Saber si es admin
$esAdmin = ($_SESSION['rol'] === 'Admin');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>💝 Donaciones - Refugio de Animales</title>
    <link rel="stylesheet" href="static/style/style.css">
</head>
<body>
    <!-- 🐾 HEADER -->
    <header>
        <div class="logo">🐾 <span>Refugio de Animales</span></div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="animales.php">Animales</a>
            <a href="donaciones.php" class="active">Donaciones</a>

            <?php if ($esAdmin): ?>
                <a href="solicitudes.php">Solicitudes</a>
                <a href="admin_panel.php">Panel Admin</a>
            <?php elseif ($_SESSION['rol'] === 'Cliente'): ?>
                <a href="perfil.php">Mi Perfil</a>
            <?php endif; ?>

            <a href="logout.php" class="btn">Cerrar sesión</a>
        </nav>
    </header>

    <!-- 💚 HERO -->
    <section class="hero">
        <div class="hero-content">
            <h1>💝 Donaciones</h1>
            <p>Gracias a personas como tú, seguimos brindando amor, alimento y hogar a nuestros peludos 🐕🐈</p>
        </div>
        <div class="hero-img">
            <img src="imagenes/donaciones_banner.png" alt="Donaciones Refugio">
        </div>
    </section>

    <!-- 🧾 TABLA DE DONACIONES -->
    <section class="tabla-donaciones">
        <div class="tabla-header">
            <h2>📋 Registro de Donaciones</h2>
            <?php if ($esAdmin): ?>
                <a href="agregar_donacion.php" class="btn-agregar">+ Nueva Donación</a>
            <?php endif; ?>
        </div>

        <?php if ($result->num_rows > 0): ?>
            <div class="tabla-scroll">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Donante</th>
                            <th>Correo</th>
                            <th>Monto</th>
                            <th>Tipo</th>
                            <th>Descripción</th>
                            <th>Fecha</th>
                            <?php if ($esAdmin): ?><th>Acciones</th><?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id_donacion'] ?></td>
                                <td><?= htmlspecialchars($row['nombre_donante']) ?></td>
                                <td><?= htmlspecialchars($row['correo']) ?></td>
                                <td><?= $row['monto'] ? "$" . number_format($row['monto'], 2) : '—' ?></td>
                                <td><?= htmlspecialchars($row['tipo']) ?></td>
                                <td><?= nl2br(htmlspecialchars($row['descripcion'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($row['fecha_donacion'])) ?></td>
                                <?php if ($esAdmin): ?>
                                <td class="acciones">
                                    <a href="editar_donacion.php?id=<?= $row['id_donacion'] ?>" class="btn-small">✏️ Editar</a>
                                    <a href="eliminar_donacion.php?id=<?= $row['id_donacion'] ?>" class="btn-small btn-danger" onclick="return confirm('¿Seguro que deseas eliminar esta donación?')">🗑️ Eliminar</a>
                                </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="no-data">Aún no se han registrado donaciones 💸</p>
        <?php endif; ?>
    </section>

    <!-- 🐾 FOOTER -->
    <footer>
        <p>Refugio de Animales © <?= date('Y'); ?> | Unidos por las huellas 🐾</p>
    </footer>
</body>
</html>
