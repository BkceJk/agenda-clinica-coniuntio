<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);
error_reporting(0);

include('conn.php');
include('config.php');

use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
    $nombre = mysqli_real_escape_string($conn, $_POST['nombre']);
    $apellido_p = mysqli_real_escape_string($conn, $_POST['apellido_p']);
    $apellido_m = mysqli_real_escape_string($conn, $_POST['apellido_m']);
    $rut = mysqli_real_escape_string($conn, $_POST['rut']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telefono = mysqli_real_escape_string($conn, $_POST['telefono']);
    $servicio = mysqli_real_escape_string($conn, $_POST['servicio']);
    $nota = mysqli_real_escape_string($conn, $_POST['nota']);

    // SEGURIDAD: Si la fecha local llega vacía por error de JS o caché, usamos la del servidor
    $fecha_final = !empty($_POST['fecha_local']) ? $_POST['fecha_local'] : date('Y-m-d H:i:s');
    $fecha_local = mysqli_real_escape_string($conn, $fecha_final);

    // Generación del ID Personalizado: MMYY + Correlativo
    $mes = date('m');
    $anio = date('y');
    $prefix = $mes . $anio;
    
    // Contamos cuantas hay este mes
    $count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM solicitudes_agenda WHERE id LIKE '$prefix%'");
        if (!$count_query) throw new Exception("Error al contar solicitudes: " . mysqli_error($conn));
        
    $count_data = mysqli_fetch_assoc($count_query);
    $correlativo = str_pad($count_data['total'] + 1, 4, '0', STR_PAD_LEFT);
    
    $id_solicitud = $prefix . $correlativo;

    $sql = "INSERT INTO solicitudes_agenda (id, nombre, apellido_paterno, apellido_materno, rut, email, telefono, servicio, nota, fecha_solicitud) 
            VALUES ('$id_solicitud', '$nombre', '$apellido_p', '$apellido_m', '$rut', '$email', '$telefono', '$servicio', '$nota', '$fecha_local')";

        if (!mysqli_query($conn, $sql)) throw new Exception("Error al guardar: " . mysqli_error($conn));

        // --- ENVÍO DE CORREOS ---
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USER;
        $mail->Password = SMTP_PASS;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->isHTML(true);

        $servicio_formateado = format_service_name($servicio);

        // Correo al Paciente
        $mail->addAddress($email);
        $mail->Subject = TPL_REGISTRO_SUBJECT;
        $content_p = str_replace(['{NOMBRE}', '{ID}', '{SERVICIO}'], [$nombre, $id_solicitud, $servicio_formateado], TPL_REGISTRO_BODY);
        $mail->Body = wrap_email_html($content_p);
        $mail->send();

        // Correo a los Dueños (Aviso)
        $mail->clearAddresses();
        if (!empty(OWNER_EMAIL_1)) $mail->addAddress(OWNER_EMAIL_1);
        if (!empty(OWNER_EMAIL_2)) $mail->addAddress(OWNER_EMAIL_2);
        
        $mail->Subject = TPL_AVISO_DUEÑO_SUBJECT;
        $content_d = str_replace(['{NOMBRE}', '{ID}', '{SERVICIO}'], ["$nombre $apellido_p", $id_solicitud, $servicio_formateado], TPL_AVISO_DUEÑO_BODY);
        $mail->Body = wrap_email_html($content_d);
        $mail->send();

        echo json_encode([
            "success" => true, 
            "nSolicitud" => $id_solicitud
        ]);

    } catch (Exception $e) {
        echo json_encode(["success" => false, "error" => $e->getMessage()]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Método no permitido"]);
}
?>