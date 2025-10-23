<?php
include("conexion.php");

if (!isset($_GET['id'])) {
    echo "ID no especificado.";
    exit;
}

$id = $_GET['id'];
$conn->query("DELETE FROM donaciones WHERE id_donacion = $id");

echo "<script>alert('Donación eliminada correctamente'); window.location='donaciones.php';</script>";
?>
