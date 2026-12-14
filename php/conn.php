<?php
// php/conn.php
$host = "batxddo8kzlczqdjyzsv-mysql.services.clever-cloud.com"; 
$user = "ueoxt0cwhrefat8q"; 
$pass = "4SJmEOa4hmUA48aDUoUi"; 
$db   = "batxddo8kzlczqdjyzsv";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    // Si falla la conexión, devolvemos un JSON de error para que el frontend lo detecte
    die(json_encode(["success" => false, "message" => "Error de conexión a Clever Cloud: " . mysqli_connect_error()]));
}

// Configuración de caracteres para que se vean bien los acentos
mysqli_set_charset($conn, "utf8");