<?php
include("conexion.php");

if (!isset($_GET['id'])) {
    echo "ID de solicitud no especificado.";
    exit;
}

$id_solicitud = $_GET['id'];

// Cambiar el estado a Rechazada
$update = "UPDATE solicitudes SET estado = 'Rechazada' WHERE id_solicitud = $id_solicitud";

if ($conn->query($update)) {
    echo "<script>alert('Solicitud rechazada correctamente.'); window.location='solicitudes.php';</script>";
} else {
    echo "Error al rechazar la solicitud: " . $conn->error;
}
?>
