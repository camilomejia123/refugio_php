<?php
include("conexion.php");
session_start();

// ✅ Verificar si llegó un ID de animal
if (!isset($_GET['id'])) {
    echo "No se ha especificado un animal.";
    exit;
}

$id_animal = intval($_GET['id']);

// ✅ Obtener información del animal
$query = "SELECT * FROM animales WHERE id_animal = $id_animal";
$result = $conn->query($query);
$animal = $result->fetch_assoc();

if (!$animal) {
    echo "Animal no encontrado.";
    exit;
}

// ✅ Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mensaje = $conn->real_escape_string($_POST['mensaje']);
    $fecha = date('Y-m-d');

    $id_usuario = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 'NULL';

    $insert = "INSERT INTO solicitudes (animal_id, fecha_solicitud, mensaje, estado, id_usuario)
               VALUES ($id_animal, '$fecha', '$mensaje', 'Pendiente', $id_usuario)";

    if ($conn->query($insert)) {
        echo "<script>alert('Solicitud enviada correctamente. ¡Gracias por querer adoptar!'); window.location='index.php';</script>";
    } else {
        echo "Error al enviar la solicitud: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adoptar - <?php echo htmlspecialchars($animal['nombre']); ?></title>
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
            <a href="animales.php" class="active">Animales</a>
            <a href="donaciones.php">Donaciones</a>
            <a href="testimonios.php">Testimonios</a>
            <a href="contacto.php">Contacto</a>

            <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'Admin'): ?>
                <a href="solicitudes.php">Solicitudes</a>
                <a href="admin_panel.php">Panel Admin</a>
            <?php endif; ?>

            <?php if (isset($_SESSION['id_usuario'])): ?>
                <a href="logout.php" class="btn-logout">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php" class="btn">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- 🐶 SECCIÓN DE ADOPCIÓN -->
    <section class="contenedor-adoptar">
        <h2>Adoptar a <?php echo htmlspecialchars($animal['nombre']); ?></h2>

        <div class="detalle-animal">
            <img src="imagenes/<?php echo htmlspecialchars($animal['foto']); ?>" 
                 alt="<?php echo htmlspecialchars($animal['nombre']); ?>">
            <ul>
                <li><strong>Especie:</strong> <?php echo htmlspecialchars($animal['especie']); ?></li>
                <li><strong>Raza:</strong> <?php echo htmlspecialchars($animal['raza']); ?></li>
                <li><strong>Edad:</strong> <?php echo htmlspecialchars($animal['edad']); ?> años</li>
                <li><strong>Sexo:</strong> <?php echo htmlspecialchars($animal['sexo']); ?></li>
                <li><strong>Tamaño:</strong> <?php echo htmlspecialchars($animal['tamaño']); ?></li>
                <li><strong>Descripción:</strong> <?php echo nl2br(htmlspecialchars($animal['descripcion'])); ?></li>
            </ul>
        </div>

        <!-- 🏡 FORMULARIO DE ADOPCIÓN -->
        <div class="formulario-adopcion">
            <h3>Formulario de Adopción</h3>

            <form method="POST" class="form-adoptar">
                <label for="mensaje">Cuéntanos por qué deseas adoptar:</label>
                <textarea name="mensaje" id="mensaje" rows="4" required></textarea>
                <button type="submit" class="btn-adoptar">Enviar Solicitud 🏡</button>
            </form>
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
