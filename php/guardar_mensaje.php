<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);
error_reporting(0);

include(__DIR__ . '/conn.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $nombre = isset($_POST['name']) ? mysqli_real_escape_string($conn, $_POST['name']) : '';
        $email = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
        $mensaje = isset($_POST['message']) ? mysqli_real_escape_string($conn, $_POST['message']) : '';
        
        // Usar la fecha enviada por el navegador o la del servidor como respaldo
        $fecha_final = !empty($_POST['fecha_local']) ? $_POST['fecha_local'] : date('Y-m-d H:i:s');
        $fecha_envio = mysqli_real_escape_string($conn, $fecha_final);

        $sql = "INSERT INTO mensajes_contacto (nombre, email, mensaje, fecha_envio) VALUES ('$nombre', '$email', '$mensaje', '$fecha_envio')";
        
        if (mysqli_query($conn, $sql)) {
            echo json_encode(["success" => true]);
        } else {
            throw new Exception("Error en la base de datos: " . mysqli_error($conn));
        }
    } catch (Exception $e) {
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
}
?>