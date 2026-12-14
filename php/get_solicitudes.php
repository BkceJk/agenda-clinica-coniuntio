<?php
include('conn.php');
header('Content-Type: application/json');

// Solo traemos las solicitudes que aún están pendientes
$query = "SELECT * FROM solicitudes_agenda WHERE estado = 'pendiente' ORDER BY fecha_solicitud DESC";
$result = mysqli_query($conn, $query);

$solicitudes = [];
while($row = mysqli_fetch_assoc($result)) { $solicitudes[] = $row; }
echo json_encode($solicitudes);