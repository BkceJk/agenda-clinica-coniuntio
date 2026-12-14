<?php
// Desactivar reporte de errores de PHP hacia la salida para no romper el JSON
error_reporting(0);
include('conn.php');
header('Content-Type: application/json');
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!$conn) {
        echo json_encode(["success" => false, "message" => "Error de conexión a la base de datos."]);
        exit;
    }

    $user = mysqli_real_escape_string($conn, $_POST['user']);
    $pass = $_POST['password'];

    $query = "SELECT * FROM usuarios WHERE usuario = '$user' OR email = '$user'";
    $result = mysqli_query($conn, $query);

    if ($row = mysqli_fetch_assoc($result)) {
        // Por ahora comparamos texto plano. Luego usaremos password_verify($pass, $row['password'])
        if ($pass === $row['password']) {
            $_SESSION['admin_user'] = $row['usuario'];
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "message" => "Contraseña incorrecta."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "El usuario no existe."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Acceso denegado."]);
}