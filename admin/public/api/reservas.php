<?php
require_once __DIR__ . '/../../app/controllers/ReservaController.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';

// Verificar autenticación
$authController = new AuthController();
$authController->requireAuth();

$controller = new ReservaController();

// Obtener el método HTTP y los datos
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

// Si no hay datos JSON, usar POST data
if (!$input && $method === 'POST') {
    $input = $_POST;
}

$response = ['success' => false, 'message' => 'Acción no válida'];

try {
    if ($method === 'POST') {
        $action = $input['action'] ?? '';
        
        switch ($action) {
            case 'completar':
                $id = $input['id'] ?? 0;
                if ($id) {
                    $result = $controller->completarReserva($id);
                    $response = [
                        'success' => $result,
                        'message' => $result ? 'Reserva completada correctamente' : 'Error al completar la reserva'
                    ];
                } else {
                    $response = ['success' => false, 'message' => 'ID de reserva requerido'];
                }
                break;
                
            case 'cancelar':
                $id = $input['id'] ?? 0;
                if ($id) {
                    $result = $controller->cancelarReserva($id);
                    $response = [
                        'success' => $result,
                        'message' => $result ? 'Reserva cancelada correctamente' : 'Error al cancelar la reserva'
                    ];
                } else {
                    $response = ['success' => false, 'message' => 'ID de reserva requerido'];
                }
                break;
                
            case 'get':
                $id = $_GET['id'] ?? 0;
                if ($id) {
                    $reserva = $controller->getReserva($id);
                    $response = [
                        'success' => !empty($reserva),
                        'reserva' => $reserva
                    ];
                } else {
                    $response = ['success' => false, 'message' => 'ID de reserva requerido'];
                }
                break;
                
            default:
                $response = ['success' => false, 'message' => 'Acción no reconocida'];
                break;
        }
    } elseif ($method === 'GET') {
        $action = $_GET['action'] ?? '';
        
        if ($action === 'get') {
            $id = $_GET['id'] ?? 0;
            if ($id) {
                $reserva = $controller->getReserva($id);
                $response = [
                    'success' => !empty($reserva),
                    'reserva' => $reserva
                ];
            } else {
                $response = ['success' => false, 'message' => 'ID de reserva requerido'];
            }
        } else {
            // Obtener todas las reservas
            $reservas = $controller->getAllReservas();
            $response = [
                'success' => true,
                'reservas' => $reservas
            ];
        }
    }
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => 'Error interno del servidor: ' . $e->getMessage()
    ];
}

// Enviar respuesta JSON
header('Content-Type: application/json');
echo json_encode($response);
?> 