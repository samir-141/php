<?php
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "Error PHP: $errstr en $errfile línea $errline"
    ]);
    exit;
});

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

// Cargar configuración
require_once dirname(__DIR__, 2) . '/app/config/config.php';
require_once ROOT_PATH . '/app/config/database.php';

try {
    // Obtener parámetros de FullCalendar
    $start = isset($_GET['start']) ? $_GET['start'] : date('Y-m-01');
    $end = isset($_GET['end']) ? $_GET['end'] : date('Y-m-t');

    // Obtener conexión a la base de datos
    $db = Database::getInstance()->getConnection();
    
    // Consultar eventos/reservas para el calendario
    $stmt = $db->prepare("
        SELECT 
            r.id,
            CONCAT(r.fecha, ' ', r.hora_inicio) as start,
            CONCAT(r.fecha, ' ', r.hora_fin) as end,
            CONCAT(c.nombre, ' - ', s.nombre) as title,
            r.estado,
            CASE 
                WHEN r.estado = 'confirmada' THEN '#10b981'
                WHEN r.estado = 'pendiente' THEN '#f59e0b'
                WHEN r.estado = 'cancelada' THEN '#ef4444'
                ELSE '#6b7280'
            END as color
        FROM reservas r
        LEFT JOIN clientes c ON r.cliente_id = c.id
        LEFT JOIN servicios s ON r.servicio_id = s.id
        WHERE r.fecha BETWEEN ? AND ?
        ORDER BY r.fecha, r.hora_inicio
    ");
    
    $stmt->execute([$start, $end]);
    $eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Formatear eventos para FullCalendar
    $eventosFormateados = [];
    foreach ($eventos as $evento) {
        $eventosFormateados[] = [
            'id' => $evento['id'],
            'title' => $evento['title'],
            'start' => $evento['start'],
            'end' => $evento['end'],
            'color' => $evento['color'],
            'extendedProps' => [
                'estado' => $evento['estado']
            ]
        ];
    }

    // Respuesta exitosa
    echo json_encode($eventosFormateados);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?> 