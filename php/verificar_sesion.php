<?php
session_start();
header('Content-Type: application/json');

// Retorna si el usuario está autenticado o no
echo json_encode(['autenticado' => isset($_SESSION['admin_user'])]);
?>