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
    // Verificar método HTTP
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Método no permitido'
        ]);
        exit;
    }

    // Verificar si el usuario está logueado
    if (!isset($_SESSION['cliente_id'])) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Usuario no autenticado'
        ]);
        exit;
    }
    
    $cliente_id = $_SESSION['cliente_id'];
    
    // Obtener datos JSON
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['reserva_id']) || !is_numeric($input['reserva_id'])) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'message' => 'ID de reserva inválido'
        ]);
        exit;
    }
    
    $reserva_id = (int)$input['reserva_id'];
    
    // Verificar que la reserva pertenece al cliente y puede ser cancelada
    $sql = "SELECT r.*, 
                   DATEDIFF(r.fecha, CURDATE()) as dias_restantes
            FROM reservas r
            WHERE r.id = ? AND r.cliente_id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$reserva_id, $cliente_id]);
    $reserva = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$reserva) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Reserva no encontrada o no tienes permisos para cancelarla'
        ]);
        exit;
    }
    
    // Verificar que la reserva no esté ya cancelada o completada
    if ($reserva['estado'] === 'cancelada') {
        echo json_encode([
            'success' => false,
            'message' => 'La reserva ya está cancelada'
        ]);
        exit;
    }
    
    if ($reserva['estado'] === 'completada') {
        echo json_encode([
            'success' => false,
            'message' => 'No se puede cancelar una reserva que ya ha sido completada'
        ]);
        exit;
    }
    
    // Verificar que sea con al menos 2 días de anticipación
    if ($reserva['dias_restantes'] < 2) {
        echo json_encode([
            'success' => false,
            'message' => 'Solo puedes cancelar reservas con al menos 2 días de anticipación'
        ]);
        exit;
    }
    
    // Cancelar la reserva
    $stmt = $pdo->prepare("
        UPDATE reservas 
        SET estado = 'cancelada', fecha_actualizacion = NOW()
        WHERE id = ?
    ");
    
    $result = $stmt->execute([$reserva_id]);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Reserva cancelada exitosamente',
            'reserva_id' => $reserva_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'message' => 'Error al cancelar la reserva'
        ]);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error de base de datos: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error interno: ' . $e->getMessage()
    ]);
}
?> 