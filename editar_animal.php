<?php
session_start();
include("conexion.php");

// 🔒 Solo el Admin puede acceder
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

// Verificar que venga un ID válido
if (!isset($_GET['id'])) {
    echo "ID no especificado.";
    exit;
}

$id = $_GET['id'];

// Obtener los datos del animal
$sql = "SELECT * FROM animales WHERE id_animal = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "Animal no encontrado.";
    exit;
}

$animal = $result->fetch_assoc();

// Guardar cambios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $especie = $_POST['especie'];
    $raza = $_POST['raza'];
    $edad = $_POST['edad'];
    $sexo = $_POST['sexo'];
    $tamano = $_POST['tamano'];
    $descripcion = $_POST['descripcion'];
    $estado = $_POST['estado'];

    // Manejo de la foto
    $foto = $animal['foto'];
    if (!empty($_FILES['foto']['name'])) {
        $carpeta = "assets/images/";
        if (!is_dir($carpeta)) mkdir($carpeta, 0777, true);
        $foto = basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $carpeta . $foto);
    }

    $sql = "UPDATE animales SET 
                nombre='$nombre',
                especie='$especie',
                raza='$raza',
                edad='$edad',
                sexo='$sexo',
                tamaño='$tamano',
                descripcion='$descripcion',
                foto='$foto',
                estado='$estado'
            WHERE id_animal=$id";

    if ($conn->query($sql)) {
        echo "<script>alert('🐾 Animal actualizado correctamente'); window.location='animales.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>✏️ Editar Animal - Refugio de Animales</title>
    <link rel="stylesheet" href="static/style/style.css">
</head>
<body>

    <!-- 🐾 HEADER -->
    <header class="header">
        <div class="logo">
            🐾 <span>Refugio de Animales</span>
        </div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="animales.php" class="active">Animales</a>
            <a href="donaciones.php">Donaciones</a>
            <a href="solicitudes.php">Solicitudes</a>
            <a href="admin_panel.php">Panel Admin</a>
            <a href="logout.php" class="btn-logout">Cerrar sesión</a>
        </nav>
    </header>

    <!-- 🐶 FORMULARIO -->
    <main class="main-content">
        <section class="form-container fadeIn">
            <h1>✏️ Editar Información del Animal</h1>
            <p>Actualiza los datos del peludito seleccionado.</p>

            <form method="POST" enctype="multipart/form-data" class="styled-form">
                <label>Nombre:</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($animal['nombre']) ?>" required>

                <label>Especie:</label>
                <select name="especie" required>
                    <option value="Perro" <?= $animal['especie']=='Perro'?'selected':'' ?>>Perro</option>
                    <option value="Gato" <?= $animal['especie']=='Gato'?'selected':'' ?>>Gato</option>
                    <option value="Otro" <?= $animal['especie']=='Otro'?'selected':'' ?>>Otro</option>
                </select>

                <label>Raza:</label>
                <input type="text" name="raza" value="<?= htmlspecialchars($animal['raza']) ?>">

                <label>Edad (en años):</label>
                <input type="number" name="edad" value="<?= htmlspecialchars($animal['edad']) ?>" min="0">

                <label>Sexo:</label>
                <select name="sexo" required>
                    <option value="Macho" <?= $animal['sexo']=='Macho'?'selected':'' ?>>Macho</option>
                    <option value="Hembra" <?= $animal['sexo']=='Hembra'?'selected':'' ?>>Hembra</option>
                </select>

                <label>Tamaño:</label>
                <select name="tamano" required>
                    <option value="Pequeño" <?= $animal['tamaño']=='Pequeño'?'selected':'' ?>>Pequeño</option>
                    <option value="Mediano" <?= $animal['tamaño']=='Mediano'?'selected':'' ?>>Mediano</option>
                    <option value="Grande" <?= $animal['tamaño']=='Grande'?'selected':'' ?>>Grande</option>
                </select>

                <label>Descripción:</label>
                <textarea name="descripcion" rows="4"><?= htmlspecialchars($animal['descripcion']) ?></textarea>

                <label>Estado:</label>
                <select name="estado">
                    <option value="Disponible" <?= $animal['estado']=='Disponible'?'selected':'' ?>>Disponible</option>
                    <option value="Adoptado" <?= $animal['estado']=='Adoptado'?'selected':'' ?>>Adoptado</option>
                </select>

                <label>Foto actual:</label><br>
                <?php if ($animal['foto']): ?>
                    <img src="assets/images/<?= htmlspecialchars($animal['foto']) ?>" width="150" class="preview-img"><br>
                <?php endif; ?>
                <input type="file" name="foto" accept="image/*"><br>

                <div class="form-actions">
                    <button type="submit" class="btn">Guardar Cambios</button>
                    <a href="animales.php" class="btn-secondary">Cancelar</a>
                </div>
            </form>
        </section>
    </main>

    <!-- 🐾 FOOTER -->
    <footer class="footer fadeUp">
        <p>Refugio de Animales © <?= date('Y'); ?> | Amor por cada huella 🐾</p>
    </footer>

</body>
</html>
