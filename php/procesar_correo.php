<?php
header('Content-Type: application/json');

// Desactivamos la salida de errores directa para no corromper el JSON
ini_set('display_errors', 0);
error_reporting(0);

include(__DIR__ . '/conn.php');
include(__DIR__ . '/config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

try {
    // Verificar si los archivos de PHPMailer existen
    if (!file_exists(__DIR__ . '/PHPMailer/src/Exception.php')) {
        throw new \Exception("No se encontró la carpeta PHPMailer/src/. Verifica la estructura de carpetas en Página/php/.");
    }

    require __DIR__ . '/PHPMailer/src/Exception.php'; 
    require __DIR__ . '/PHPMailer/src/PHPMailer.php'; 
    require __DIR__ . '/PHPMailer/src/SMTP.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new \Exception("Método no permitido");
    }

    $id = isset($_POST['id']) ? mysqli_real_escape_string($conn, $_POST['id']) : '';
    $accion = isset($_POST['accion']) ? mysqli_real_escape_string($conn, $_POST['accion']) : '';
    $email_destino = isset($_POST['email']) ? mysqli_real_escape_string($conn, $_POST['email']) : '';
    
    $consulta = mysqli_query($conn, "SELECT * FROM solicitudes_agenda WHERE id = '$id'");
    if (!$consulta) throw new \Exception("Error en la consulta: " . mysqli_error($conn));
    
    $paciente = mysqli_fetch_assoc($consulta);

    if (!$paciente) {
        throw new \Exception("Solicitud N° $id no encontrada en la base de datos.");
    }

    $subject = '';
    $body_text = '';

    $servicio_formateado = format_service_name($paciente['servicio']);

    if ($accion == 'aceptar') {
        $fecha = isset($_POST['fecha']) ? mysqli_real_escape_string($conn, $_POST['fecha']) : ''; 
        $hora = isset($_POST['hora']) ? mysqli_real_escape_string($conn, $_POST['hora']) : '';
        
        if (empty($fecha) || empty($hora)) {
            throw new \Exception("Debe especificar fecha y hora para confirmar la cita.");
        }

        $sql = "UPDATE solicitudes_agenda SET estado='aceptada', fecha_cita='$fecha', hora_cita='$hora' WHERE id='$id'";
        if (!mysqli_query($conn, $sql)) throw new \Exception("Error al actualizar la base de datos: " . mysqli_error($conn));
        
        $fecha_formateada = format_date_spanish($fecha);

        // Usamos la plantilla de confirmación de config.php
        $subject = TPL_CONFIRMACION_SUBJECT;
        $body_text = str_replace(['{NOMBRE}', '{ID}', '{FECHA}', '{HORA}', '{SERVICIO}'], [$paciente['nombre'], $id, $fecha_formateada, $hora, $servicio_formateado], TPL_CONFIRMACION_BODY);
    } else {
        $motivo = isset($_POST['motivo']) ? mysqli_real_escape_string($conn, $_POST['motivo']) : 'Sin motivo especificado';
        $sql = "UPDATE solicitudes_agenda SET estado='rechazada', motivo_rechazo='$motivo' WHERE id='$id'";
        if (!mysqli_query($conn, $sql)) throw new \Exception("Error al actualizar la base de datos: " . mysqli_error($conn));
        
        // Usamos la plantilla de rechazo de config.php
        $subject = TPL_RECHAZO_SUBJECT;
        $body_text = str_replace(['{NOMBRE}', '{ID}', '{MOTIVO}', '{SERVICIO}'], [$paciente['nombre'], $id, $motivo, $servicio_formateado], TPL_RECHAZO_BODY);
    }

    $mail = new PHPMailer(true);
    // Configuración SMTP usando las constantes de config.php
    $mail->isSMTP();
    $mail->Host = SMTP_HOST; 
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->Port = SMTP_PORT;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
    $mail->addAddress($email_destino);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    
    // Aplicamos el formato visual (Logo + Footer)
    $mail->Body = wrap_email_html($body_text);

    $mail->send();
    echo json_encode(["success" => true]);

} catch (\Exception $e) {
    http_response_code(500); 
    echo json_encode(["success" => false, "error" => $e->getMessage()]);
    exit();
}
