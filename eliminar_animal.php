<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    echo "ID no especificado.";
    exit;
}

$id = $_GET['id'];
$sql = "DELETE FROM animales WHERE id_animal = $id";

if ($conn->query($sql)) {
    echo "<script>alert('Animal eliminado correctamente'); window.location='animales.php';</script>";
} else {
    echo "<script>alert('Error al eliminar'); window.location='animales.php';</script>";
}
?>
