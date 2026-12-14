<?php
date_default_timezone_set('America/Santiago'); // Establece la zona horaria a Santiago, Chile
include(__DIR__ . '/conn.php');
include(__DIR__ . '/config.php');

// Orden cronológico inverso independiente del estado
$query = "SELECT * FROM solicitudes_agenda ORDER BY fecha_solicitud DESC";
$result = mysqli_query($conn, $query);
?>
<html>
<head>
    <title>Reporte Mensual</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .status-tag { padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 0.8rem; text-transform: uppercase; display: inline-block; }
        .status-pendiente { background-color: #fff3cd; color: #856404; } /* Amarillo */
        .status-aceptada { background-color: #d4edda; color: #155724; }  /* Verde */
        .status-rechazada { background-color: #f8d7da; color: #721c24; } /* Rojo */
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>Reporte Detallado de Solicitudes - <?php echo date('m/Y'); ?></h2>
    </div>
    <table>
        <thead>
            <tr>
                <th>N° Solicitud</th>
                <th>Nombre Completo</th>
                <th>Servicio</th>
                <th>Mensaje (Nota)</th>
                <th>Fecha Solicitud</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result)): 
                $estado_label = $row['estado'] == 'pendiente' ? 'En espera' : ($row['estado'] == 'aceptada' ? 'Programado' : 'Rechazada');
                $nombre = $row['nombre'] . ' ' . $row['apellido_paterno'] . ' ' . $row['apellido_materno'];
                $servicio = format_service_name($row['servicio']);
            ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $nombre; ?></td>
                <td><?php echo $servicio; ?></td>
                <td><?php echo !empty($row['nota']) ? $row['nota'] : 'null'; ?></td>
                <td><?php echo (new DateTime($row['fecha_solicitud']))->format('d/m/Y H:i'); ?></td>
                <td><span class="status-tag status-<?php echo $row['estado']; ?>"><?php echo $estado_label; ?></span></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>