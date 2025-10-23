<?php
session_start();
include("conexion.php");

// ✅ Solo usuarios autenticados pueden acceder
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit;
}

// ✅ Solo permitir acceso a Admin o Cliente (Voluntario)
$rol = $_SESSION['rol'];
if ($rol !== 'Admin' && $rol !== 'Cliente') {
    header("Location: index.php");
    exit;
}

// ✅ Procesar formulario de creación
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $especie = $conn->real_escape_string($_POST['especie']);
    $raza = $conn->real_escape_string($_POST['raza']);
    $edad = intval($_POST['edad']);
    $sexo = $conn->real_escape_string($_POST['sexo']);
    $tamano = $conn->real_escape_string($_POST['tamano']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $estado = "Disponible";

    // 📸 Manejo de la imagen
    $foto = null;
    if (!empty($_FILES['foto']['name'])) {
        $carpeta = "assets/images/";
        if (!is_dir($carpeta)) mkdir($carpeta, 0777, true);
        $foto = basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $carpeta . $foto);
    }

    $sql = "INSERT INTO animales (nombre, especie, raza, edad, sexo, tamaño, descripcion, foto, estado)
            VALUES ('$nombre', '$especie', '$raza', '$edad', '$sexo', '$tamano', '$descripcion', '$foto', '$estado')";

    if ($conn->query($sql)) {
        echo "<script>alert('🐾 Animal agregado correctamente'); window.location='animales.php';</script>";
    } else {
        echo "<script>alert('Error al agregar el animal');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Animal | Refugio de Animales</title>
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

            <?php if ($rol === 'Admin'): ?>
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

    <!-- 🐕 FORMULARIO AGREGAR ANIMAL -->
    <section class="formulario-agregar">
        <div class="contenedor-form">
            <h2>🐾 Agregar Nuevo Animal</h2>
            <p>Completa la información para registrar un nuevo amigo en el refugio.</p>

            <form method="POST" enctype="multipart/form-data" class="form-animal">
                <div class="form-grupo">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" required>
                </div>

                <div class="form-grupo">
                    <label>Especie:</label>
                    <select name="especie" required>
                        <option value="Perro">Perro</option>
                        <option value="Gato">Gato</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div class="form-grupo">
                    <label>Raza:</label>
                    <input type="text" name="raza">
                </div>

                <div class="form-grupo">
                    <label>Edad (años):</label>
                    <input type="number" name="edad" min="0">
                </div>

                <div class="form-grupo">
                    <label>Sexo:</label>
                    <select name="sexo" required>
                        <option value="Macho">Macho</option>
                        <option value="Hembra">Hembra</option>
                    </select>
                </div>

                <div class="form-grupo">
                    <label>Tamaño:</label>
                    <select name="tamano" required>
                        <option value="Pequeño">Pequeño</option>
                        <option value="Mediano">Mediano</option>
                        <option value="Grande">Grande</option>
                    </select>
                </div>

                <div class="form-grupo">
                    <label>Descripción:</label>
                    <textarea name="descripcion" rows="4" placeholder="Describe brevemente al animal..."></textarea>
                </div>

                <div class="form-grupo">
                    <label>Foto:</label>
                    <input type="file" name="foto" accept="image/*">
                </div>

                <button type="submit" class="btn">Agregar Animal 🐶</button>
            </form>

            <div class="volver">
                <a href="animales.php" class="btn-volver">⬅ Volver a Animales</a>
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
