<?php
include("conexion.php");

if (!isset($_GET['id'])) {
    echo "ID de solicitud no especificado.";
    exit;
}

$id_solicitud = $_GET['id'];

// Buscar el animal relacionado
$query = "SELECT animal_id FROM solicitudes WHERE id_solicitud = $id_solicitud";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $animal_id = $row['animal_id'];

    // Actualizar estado de la solicitud
    $conn->query("UPDATE solicitudes SET estado = 'Aprobada' WHERE id_solicitud = $id_solicitud");

    // Cambiar estado del animal a 'Adoptado'
    $conn->query("UPDATE animales SET estado = 'Adoptado' WHERE id_animal = $animal_id");

    echo "<script>alert('Solicitud aprobada y animal marcado como adoptado.'); window.location='solicitudes.php';</script>";
} else {
    echo "Solicitud no encontrada.";
}
?>
