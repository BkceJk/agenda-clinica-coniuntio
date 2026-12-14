<?php
include('conn.php');
header('Content-Type: application/json');

// LIMPIEZA AUTOMÁTICA: Borrar solicitudes con más de 2 meses de antigüedad
mysqli_query($conn, "DELETE FROM solicitudes_agenda WHERE fecha_solicitud < DATE_SUB(NOW(), INTERVAL 2 MONTH)");

// Consultamos todas las solicitudes sin importar el estado
$query = "SELECT * FROM solicitudes_agenda ORDER BY fecha_solicitud DESC";
$result = mysqli_query($conn, $query);

$solicitudes = [];
while($row = mysqli_fetch_assoc($result)) { $solicitudes[] = $row; }
echo json_encode($solicitudes);