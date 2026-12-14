<?php
include('conn.php');
header('Content-Type: application/json');

$query = "SELECT * FROM mensajes_contacto ORDER BY fecha_envio DESC";
$result = mysqli_query($conn, $query);

$mensajes = [];
while($row = mysqli_fetch_assoc($result)) { $mensajes[] = $row; }
echo json_encode($mensajes);