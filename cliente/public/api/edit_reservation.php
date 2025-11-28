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
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Usuario no autenticado'
        ]);
        exit;
    }
    
    $cliente_id = $_SESSION['cliente_id'];
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Obtener datos de la reserva para editar
        if (!isset($_GET['reserva_id']) || !is_numeric($_GET['reserva_id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'ID de reserva inválido'
            ]);
            exit;
        }
        
        $reserva_id = (int)$_GET['reserva_id'];
        
        // Obtener datos de la reserva
        $sql = "SELECT r.*, 
                       s.nombre as servicio_nombre, 
                       s.precio as servicio_precio,
                       s.duracion as servicio_duracion,
                       b.nombre as barbero_nombre,
                       DATEDIFF(r.fecha, CURDATE()) as dias_restantes
                FROM reservas r
                INNER JOIN reservas_servicios rs ON r.id = rs.reserva_id
                INNER JOIN servicios s ON rs.servicio_id = s.id
                LEFT JOIN barberos b ON r.barbero_id = b.id
                WHERE r.id = ? AND r.cliente_id = ?";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$reserva_id, $cliente_id]);
        $reserva = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$reserva) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Reserva no encontrada'
            ]);
            exit;
        }
        
        // Verificar que se puede editar
        if ($reserva['dias_restantes'] < 2) {
            echo json_encode([
                'success' => false,
                'message' => 'Solo puedes editar reservas con al menos 2 días de anticipación'
            ]);
            exit;
        }
        
        if (!in_array($reserva['estado'], ['pendiente', 'confirmada'])) {
            echo json_encode([
                'success' => false,
                'message' => 'No se puede editar una reserva cancelada o completada'
            ]);
            exit;
        }
        
        // Obtener barberos disponibles
        $stmt = $pdo->prepare("SELECT id, nombre FROM barberos WHERE activo = 1 ORDER BY nombre");
        $stmt->execute();
        $barberos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Obtener horarios disponibles para la fecha actual de la reserva
        $fechaParaHorarios = isset($_GET['fecha']) ? $_GET['fecha'] : $reserva['fecha'];
        
        $stmt = $pdo->prepare("SELECT hora_inicio, hora_fin FROM horarios WHERE activo = 1 ORDER BY hora_inicio");
        $stmt->execute();
        $horariosBase = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $horarios = [];
        foreach ($horariosBase as $horario) {
            // Verificar disponibilidad (excluyendo la reserva actual)
            $sqlDisp = "SELECT COUNT(*) as total
                       FROM reservas
                       WHERE fecha = ? 
                       AND hora_inicio = ?
                       AND estado != 'cancelada'
                       AND id != ?";
            $stmtDisp = $pdo->prepare($sqlDisp);
            $stmtDisp->execute([$fechaParaHorarios, $horario['hora_inicio'], $reserva_id]);
            $disponibilidad = $stmtDisp->fetch(PDO::FETCH_ASSOC);
            
            $horarios[] = [
                'hora_inicio' => $horario['hora_inicio'],
                'hora_fin' => $horario['hora_fin'],
                'disponible' => $disponibilidad['total'] == 0,
                'es_actual' => $horario['hora_inicio'] === $reserva['hora_inicio'] && $fechaParaHorarios === $reserva['fecha']
            ];
        }
        
        echo json_encode([
            'success' => true,
            'reserva' => $reserva,
            'barberos' => $barberos,
            'horarios' => $horarios
        ]);
        
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Actualizar la reserva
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
        $nueva_fecha = $input['fecha'] ?? null;
        $nueva_hora = $input['hora_inicio'] ?? null;
        $nuevo_barbero_id = !empty($input['barbero_id']) ? (int)$input['barbero_id'] : null;
        
        // Validar datos
        if (!$nueva_fecha || !$nueva_hora) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Fecha y hora son requeridas'
            ]);
            exit;
        }
        
        // Verificar que la reserva pertenece al cliente
        $stmt = $pdo->prepare("SELECT * FROM reservas WHERE id = ? AND cliente_id = ?");
        $stmt->execute([$reserva_id, $cliente_id]);
        $reserva = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$reserva) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Reserva no encontrada'
            ]);
            exit;
        }
        
        // Verificar disponibilidad del nuevo horario
        $sqlDisp = "SELECT COUNT(*) as total
                   FROM reservas
                   WHERE fecha = ? 
                   AND hora_inicio = ?
                   AND estado != 'cancelada'
                   AND id != ?";
        
        $params = [$nueva_fecha, $nueva_hora, $reserva_id];
        if ($nuevo_barbero_id) {
            $sqlDisp .= " AND barbero_id = ?";
            $params[] = $nuevo_barbero_id;
        }
        
        $stmt = $pdo->prepare($sqlDisp);
        $stmt->execute($params);
        $disponibilidad = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($disponibilidad['total'] > 0) {
            echo json_encode([
                'success' => false,
                'message' => 'El horario seleccionado no está disponible'
            ]);
            exit;
        }
        
        // Obtener duración del servicio para calcular hora_fin
        $stmt = $pdo->prepare("
            SELECT s.duracion 
            FROM servicios s
            INNER JOIN reservas_servicios rs ON s.id = rs.servicio_id
            WHERE rs.reserva_id = ?
        ");
        $stmt->execute([$reserva_id]);
        $servicio = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $duracion = $servicio['duracion'];
        $nueva_hora_fin = date('H:i:s', strtotime($nueva_hora . ' +' . $duracion . ' minutes'));
        
        // Actualizar la reserva
        $stmt = $pdo->prepare("
            UPDATE reservas 
            SET fecha = ?, hora_inicio = ?, hora_fin = ?, barbero_id = ?, fecha_actualizacion = NOW()
            WHERE id = ?
        ");
        
        $result = $stmt->execute([$nueva_fecha, $nueva_hora, $nueva_hora_fin, $nuevo_barbero_id, $reserva_id]);
        
        if ($result) {
            echo json_encode([
                'success' => true,
                'message' => 'Reserva actualizada exitosamente',
                'reserva_id' => $reserva_id
            ]);
        } else {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Error al actualizar la reserva'
            ]);
        }
        
    } else {
        http_response_code(405);
        echo json_encode([
            'success' => false,
            'message' => 'Método no permitido'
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