<?php
include("conexion.php");
session_start();

$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_usuario = trim($_POST['nombre_usuario']);
    $contrasena = trim($_POST['contrasena']);
    $rol = 'Voluntario'; // 🔒 Solo se permiten registros de voluntarios

    // Verificar si el usuario ya existe
    $checkUser = $conn->prepare("SELECT * FROM usuarios WHERE nombre_usuario = ?");
    $checkUser->bind_param("s", $nombre_usuario);
    $checkUser->execute();
    $resultado = $checkUser->get_result();

    if ($resultado->num_rows > 0) {
        $mensaje = "⚠️ Este nombre de usuario ya está registrado.";
    } else {
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre_usuario, contrasena, rol) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nombre_usuario, $hash, $rol);

        if ($stmt->execute()) {
            // 🔹 Iniciar sesión automáticamente
            $id_nuevo = $stmt->insert_id;
            $_SESSION['id_usuario'] = $id_nuevo;
            $_SESSION['nombre_usuario'] = $nombre_usuario;
            $_SESSION['rol'] = $rol;

            // Redirigir al panel correspondiente
            header("Location: voluntario_panel.php");
            exit;
        } else {
            $mensaje = "❌ Error al registrar el usuario. Inténtalo de nuevo.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - Refugio de Animales</title>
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
                <a href="login.php" class="btn-login">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- 🔹 Contenido principal -->
    <div class="login-container">
        <h2>🐕 Registro de Usuario</h2>

        <?php if ($mensaje): ?>
            <div class="alerta-error"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <label>Nombre de usuario:</label>
            <input type="text" name="nombre_usuario" required>

            <label>Contraseña:</label>
            <input type="password" name="contrasena" required>

            <button type="submit">Registrar</button>
        </form>

        <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
    </div>

    <!-- 🔹 Footer -->
    <footer style="text-align:center; margin-top:40px; color:#666; font-size:0.9rem;">
        © <?= date('Y'); ?> Refugio de Animales 🐶🐱 - Todos los derechos reservados
    </footer>

</body>
</html>
