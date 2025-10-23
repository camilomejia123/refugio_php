<?php
session_start();
include("conexion.php");

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre_donante'];
    $correo = $_POST['correo'];
    $monto = $_POST['monto'] ?? null;
    $descripcion = $_POST['descripcion'] ?? null;
    $tipo = $_POST['tipo'];

    $stmt = $conn->prepare("INSERT INTO donaciones (nombre_donante, correo, monto, descripcion, tipo) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdss", $nombre, $correo, $monto, $descripcion, $tipo);

    if ($stmt->execute()) {
        echo "<script>alert('Donación registrada correctamente. ¡Gracias por tu apoyo!'); window.location='donaciones.php';</script>";
    } else {
        echo "<script>alert('Error al guardar la donación');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Donación - Refugio de Animales</title>
    <link rel="stylesheet" href="static/style/style.css">
    <style>
        .hidden { display: none; }
        .form-group { margin-bottom: 15px; }
        .form-group label { font-weight: bold; }
        .form-actions { margin-top: 20px; }
    </style>
</head>
<body class="pagina-donaciones">

    <!-- 🌈 ENCABEZADO GLOBAL -->
    <header class="header-principal">
        <div class="logo">
            🐾 <span>Refugio de Animales</span>
        </div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="animales.php">Animales</a>
            <a href="adoptar.php">Adoptar</a>
            <a href="donaciones.php" class="active">Donaciones</a>
            <a href="contacto.php">Contacto</a>

            <?php if (isset($_SESSION['rol'])): ?>
                <?php if ($_SESSION['rol'] == 'Admin'): ?>
                    <a href="admin_panel.php">Panel Admin</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-logout">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php" class="btn-login">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- 💝 FORMULARIO DE DONACIÓN -->
    <main class="main-content">
        <section class="form-container">
            <h1>💝 Registrar Donación</h1>
            <p>Selecciona el tipo de donación y completa los campos correspondientes.</p>

            <form method="POST" class="styled-form" id="donacionForm">
                <div class="form-group">
                    <label>Nombre del Donante:</label>
                    <input type="text" name="nombre_donante" placeholder="Ej: Juan Pérez" required>
                </div>

                <div class="form-group">
                    <label>Correo electrónico:</label>
                    <input type="email" name="correo" placeholder="Ej: juanperez@gmail.com">
                </div>

                <div class="form-group">
                    <label>Tipo de Donación:</label>
                    <select name="tipo" id="tipo" required>
                        <option value="">Selecciona una opción</option>
                        <option value="Dinero">💵 Dinero</option>
                        <option value="Especie">🎁 Especie</option>
                    </select>
                </div>

                <div class="form-group hidden" id="campoDinero">
                    <label>Monto (en pesos colombianos):</label>
                    <input type="number" step="0.01" name="monto" placeholder="Ej: 100000">
                </div>

                <div class="form-group hidden" id="campoEspecie">
                    <label>Descripción de la Donación:</label>
                    <textarea name="descripcion" rows="3" placeholder="Ej: Alimento, mantas, juguetes..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn">Guardar Donación</button>
                    <a href="donaciones.php" class="btn-secondary">Volver</a>
                </div>
            </form>
        </section>
    </main>

    <!-- 🌎 PIE DE PÁGINA -->
    <footer class="footer">
        <p>🐾 Refugio de Animales - Armenia, Quindío © 2025</p>
    </footer>

    <script>
        document.getElementById('tipo').addEventListener('change', function() {
            const valor = this.value;
            const campoDinero = document.getElementById('campoDinero');
            const campoEspecie = document.getElementById('campoEspecie');

            if (valor === "Dinero") {
                campoDinero.classList.remove('hidden');
                campoEspecie.classList.add('hidden');
                campoDinero.querySelector('input').required = true;
                campoEspecie.querySelector('textarea').required = false;
            } else if (valor === "Especie") {
                campoEspecie.classList.remove('hidden');
                campoDinero.classList.add('hidden');
                campoEspecie.querySelector('textarea').required = true;
                campoDinero.querySelector('input').required = false;
            } else {
                campoDinero.classList.add('hidden');
                campoEspecie.classList.add('hidden');
                campoDinero.querySelector('input').required = false;
                campoEspecie.querySelector('textarea').required = false;
            }
        });
    </script>

</body>
</html>
