<?php
include("conexion.php");
session_start();

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $contrasena = trim($_POST['contrasena']);

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE nombre_usuario = ?");
    $stmt->bind_param("s", $nombre_usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        if (password_verify($contrasena, $usuario['contrasena'])) {
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
            $_SESSION['rol'] = $usuario['rol'];

            if ($usuario['rol'] === 'Admin') {
                header("Location: admin_panel.php");
            } else {
                header("Location: voluntario_panel.php");
            }
            exit;
        } else {
            $mensaje = "❌ Contraseña incorrecta.";
        }
    } else {
        $mensaje = "⚠️ Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Refugio de Animales</title>
    <link rel="stylesheet" href="static/style/style.css">
</head>
<body>

    <!-- 🔹 Barra de navegación -->
    <header class="header-panel">
        <div class="logo">
            🐾 <span>Refugio de Animales</span>
        </div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="animales.php">Animales</a>
            <a href="donaciones.php">Donaciones</a>
            <a href="contacto.php">Contacto</a>

            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] == 'Admin'): ?>
                <a href="admin_panel.php">Panel Admin</a>
            <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] == 'Voluntario'): ?>
                <a href="voluntario_panel.php">Panel Voluntario</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['id_usuario'])): ?>
                <a href="logout.php" class="btn-logout">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php" class="btn-login active">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- 🔹 Contenedor del formulario -->
    <div class="login-container">
        <h2>🐾 Iniciar Sesión</h2>

        <?php if ($mensaje): ?>
            <div class="alerta-error"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <label>Usuario:</label>
            <input type="text" name="nombre_usuario" required>

            <label>Contraseña:</label>
            <input type="password" name="contrasena" required>

            <button type="submit">Entrar</button>
        </form>

        <p>¿Eres nuevo? <a href="registro.php">Regístrate aquí</a></p>
    </div>

    <!-- 🔹 Footer -->
    <footer style="text-align:center; margin-top:40px; color:#666; font-size:0.9rem;">
        © <?= date('Y'); ?> Refugio de Animales 🐶🐱 - Todos los derechos reservados
    </footer>

</body>
</html>
