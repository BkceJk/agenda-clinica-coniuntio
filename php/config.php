<?php
// php/config.php
// Configuración de Gmail / SMTP para PHPMailer
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'centroterapeuticoconiuntio@gmail.com');
define('SMTP_PASS', 'vgbm xiap mbhm qufx'); // Aquí pondrás tu contraseña de aplicación de Gmail
define('SMTP_PORT', 587);
define('MAIL_FROM', 'centroterapeuticoconiuntio@gmail.com');
define('MAIL_FROM_NAME', 'Centro Coniuntio');

// URL Base de la clínica (Cambia esto por tu dominio real cuando lo subas, ej: https://clinicaconiuntio.cl/)
define('BASE_URL', 'http://www.centroconiuntio.com'); 

// Correos de los dueños para notificaciones
define('OWNER_EMAIL_1', 'icandia.gomez@gmail.com');
define('OWNER_EMAIL_2', 'paula.candiag@gmail.com');

// --- PLANTILLAS DE CORREO ---

// 1. Al registrar una solicitud (Paciente)
define('TPL_REGISTRO_SUBJECT', 'Recibimos tu solicitud de agenda - Centro Coniuntio');
define('TPL_REGISTRO_BODY', 'Hola <strong>{NOMBRE}</strong>,<br><br>Hemos recibido correctamente tu solicitud de hora (N° <strong>{ID}</strong>) para el servicio de <strong>{SERVICIO}</strong>.<br><br>Nuestro equipo revisará la disponibilidad y te contactará a la brevedad para confirmar la cita.');

// 2. Al confirmar una cita (Paciente)
define('TPL_CONFIRMACION_SUBJECT', 'Cita Confirmada - Centro Coniuntio');
define('TPL_CONFIRMACION_BODY', '¡Buenas noticias, <strong>{NOMBRE}</strong>!<br><br>Tu cita para el servicio de <strong>{SERVICIO}</strong> (Solicitud N° <strong>{ID}</strong>) ha sido programada exitosamente.<br><br><strong>Fecha:</strong> {FECHA}<br><strong>Hora:</strong> {HORA} hrs.<br><br>Te esperamos en nuestro centro.');

// 3. Al rechazar una solicitud (Paciente)
define('TPL_RECHAZO_SUBJECT', 'Información sobre tu solicitud - Centro Coniuntio');
define('TPL_RECHAZO_BODY', 'Estimado/a <strong>{NOMBRE}</strong>,<br><br>Te informamos que no hemos podido procesar tu solicitud N° <strong>{ID}</strong> para el servicio de <strong>{SERVICIO}</strong> por el siguiente motivo:<br><br><em>{MOTIVO}</em><br><br>Si tienes dudas, puedes contactarnos directamente.');

// 4. Aviso de nueva solicitud (Dueños)
define('TPL_AVISO_DUEÑO_SUBJECT', 'ALERTA: Nueva Solicitud de Agenda Recibida');
define('TPL_AVISO_DUEÑO_BODY', 'Se ha registrado una nueva solicitud en el sitio web.<br><br><strong>N° Solicitud:</strong> {ID}<br><strong>Paciente:</strong> {NOMBRE}<br><strong>Servicio:</strong> {SERVICIO}<br><br>Ingresa al panel administrativo para gestionarla.');

// Función auxiliar para envolver el contenido en el formato visual (Logo + Cuerpo + Footer)
function wrap_email_html($content) {
    $logo = BASE_URL . "assets/Logo_Fondo.png";
    $footer = "&copy; " . date('Y') . " Coniuntio. Todos los derechos reservados.";
    return "
    <div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #eee; padding: 20px; border-radius: 10px;'>
        <div style='text-align: center; margin-bottom: 20px;'><img src='$logo' width='100' style='border-radius: 15%;'></div>
        <div style='line-height: 1.6; font-size: 15px;'>$content</div>
        <div style='text-align: center; margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px; color: #888; font-size: 11px;'>$footer<br>Centro terapéutico Coniuntio - Sanación Integral</div>
    </div>";
}

// Función para transformar el nombre interno del servicio a formato legible
function format_service_name($slug) {
    $map = [
        'psicoterapia' => 'Psicoterapia con enfoque transpersonal',
        'medicina-integral' => 'Medicina integral con enfoque en salud mental',
        'trabajo-social' => 'Trabajo social en salud',
        'carta-natal' => 'Carta natal enfocado en lo terapéutico',
        'counseling' => 'Counseling',
        'terapia-floral' => 'Terapia floral',
        'constelaciones-familiares' => 'Constelaciones familiares',
        'medicina-general' => 'Medicina General'
    ];
    return isset($map[$slug]) ? $map[$slug] : $slug;
}

// Función para transformar YYYY-MM-DD a "D de Mes de YYYY"
function format_date_spanish($date_str) {
    if (empty($date_str)) return '';
    $date = new DateTime($date_str);
    $day = $date->format('j');
    $month_num = $date->format('n');
    $year = $date->format('Y');
    $months = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
    ];
    return "$day de " . $months[$month_num] . " del $year";
}