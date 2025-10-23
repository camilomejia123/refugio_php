<?php
session_start();
include("conexion.php");

// Solo puede acceder el Admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

// Validar ID
if (!isset($_GET['id'])) {
    echo "ID no especificado.";
    exit;
}

$id = $_GET['id'];

// Obtener datos de la donación
$query = "SELECT * FROM donaciones WHERE id_donacion = $id";
$result = $conn->query($query);
$donacion = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre_donante'];
    $correo = $_POST['correo'];
    $monto = $_POST['monto'];
    $descripcion = $_POST['descripcion'];
    $tipo = $_POST['tipo'];

    $stmt = $conn->prepare("UPDATE donaciones SET nombre_donante=?, correo=?, monto=?, descripcion=?, tipo=? WHERE id_donacion=?");
    $stmt->bind_param("ssdssi", $nombre, $correo, $monto, $descripcion, $tipo, $id);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Donación actualizada correctamente'); window.location='donaciones.php';</script>";
    } else {
        echo "<script>alert('❌ Error al actualizar la donación');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Donación</title>
    <link rel="stylesheet" href="static/style/style.css">
</head>
<body>

    <header>
        <h1>💰 Editar Donación</h1>
        <nav>
            <a href="panel_admin.php">Inicio</a>
            <a href="animales.php">Animales</a>
            <a href="solicitudes.php">Solicitudes</a>
            <a href="donaciones.php">Donaciones</a>
            <a href="logout.php">Cerrar sesión</a>
        </nav>
    </header>

    <main class="form-container">
        <section>
            <h2>Editar información de la donación</h2>
            <form method="POST" class="form-editar">
                <label>👤 Nombre del Donante:</label>
                <input type="text" name="nombre_donante" value="<?= htmlspecialchars($donacion['nombre_donante']) ?>" required>

                <label>📧 Correo:</label>
                <input type="email" name="correo" value="<?= htmlspecialchars($donacion['correo']) ?>">

                <label>💲 Monto:</label>
                <input type="number" step="0.01" name="monto" value="<?= $donacion['monto'] ?>">

                <label>📦 Tipo:</label>
                <select name="tipo" required>
                    <option value="Dinero" <?= $donacion['tipo'] == 'Dinero' ? 'selected' : '' ?>>Dinero</option>
                    <option value="Especie" <?= $donacion['tipo'] == 'Especie' ? 'selected' : '' ?>>Especie</option>
                </select>

                <label>📝 Descripción:</label>
                <textarea name="descripcion" rows="4"><?= htmlspecialchars($donacion['descripcion']) ?></textarea>

                <div class="form-buttons">
                    <button type="submit">💾 Guardar Cambios</button>
                    <a href="donaciones.php" class="btn-volver">↩️ Volver</a>
                </div>
            </form>
        </section>
    </main>

</body>
</html>
