<?php
require_once '../../app/config/config.php';

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => "Error PHP: $errstr en $errfile línea $errline"
    ]);
    exit;
});

// Incluir configuración de base de datos
require_once '../../app/config/database.php';
$pdo = Database::getInstance()->getConnection();

try {
    // Verificar si el usuario está logueado
    if (!isset($_SESSION['cliente_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Usuario no autenticado'
        ]);
        exit;
    }
    
    $cliente_id = $_SESSION['cliente_id'];
    
    // Consultar reservas del cliente con información completa
    $sql = "SELECT r.*, 
                   s.nombre as servicio_nombre, 
                   s.precio as servicio_precio,
                   b.nombre as barbero_nombre,
                   CASE 
                       WHEN DATEDIFF(r.fecha, CURDATE()) >= 2 THEN 1 
                       ELSE 0 
                   END as puede_modificar
            FROM reservas r
            INNER JOIN reservas_servicios rs ON r.id = rs.reserva_id
            INNER JOIN servicios s ON rs.servicio_id = s.id
            LEFT JOIN barberos b ON r.barbero_id = b.id
            WHERE r.cliente_id = ? 
            ORDER BY r.fecha DESC, r.hora_inicio DESC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$cliente_id]);
    $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Formatear los datos para el frontend
    foreach ($reservas as &$reserva) {
        // Formatear fecha
        $reserva['fecha_formateada'] = date('d/m/Y', strtotime($reserva['fecha']));
        
        // Formatear hora
        $reserva['hora_formateada'] = date('H:i', strtotime($reserva['hora_inicio']));
        
        // Estado en español
        $estados = [
            'pendiente' => 'Pendiente',
            'confirmada' => 'Confirmada',
            'completada' => 'Completada',
            'cancelada' => 'Cancelada'
        ];
        $reserva['estado_texto'] = $estados[$reserva['estado']] ?? 'Desconocido';
        
        // Barbero o "Cualquier barbero"
        $reserva['barbero_texto'] = $reserva['barbero_nombre'] ?? 'Cualquier barbero';
        
        // Precio formateado
        $reserva['precio_formateado'] = 'S/' . number_format($reserva['total'], 2);
    }
    
    echo json_encode([
        'success' => true,
        'reservas' => $reservas,
        'total' => count($reservas)
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error al obtener las reservas: ' . $e->getMessage()
    ]);
}
?> 