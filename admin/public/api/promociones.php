<?php
require_once __DIR__ . '/../../app/controllers/PromocionController.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';

// Verificar autenticación
$authController = new AuthController();
$authController->requireAuth();

$controller = new PromocionController();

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
        // Si no hay datos JSON, usar POST data
        $input = $input ?: $_POST;
        // Si la acción no viene en $input, buscarla en $_POST
        $action = $input['action'] ?? $_POST['action'] ?? '';
        
        switch ($action) {
            case 'create':
                $result = $controller->create($input);
                $response = $result;
                break;
                
            case 'update':
                $id = $input['id'] ?? $_POST['id'] ?? 0;
                if ($id) {
                    $result = $controller->update($id, $input);
                    $response = $result;
                } else {
                    $response = ['success' => false, 'message' => 'ID de promoción requerido'];
                }
                break;
                
            case 'delete':
                $id = $input['id'] ?? $_POST['id'] ?? 0;
                if ($id) {
                    $result = $controller->delete($id);
                    $response = $result;
                } else {
                    $response = ['success' => false, 'message' => 'ID de promoción requerido'];
                }
                break;
                
            case 'get':
                $id = $_GET['id'] ?? 0;
                if ($id) {
                    $promocion = $controller->getById($id);
                    $response = [
                        'success' => !empty($promocion),
                        'promocion' => $promocion
                    ];
                } else {
                    $response = ['success' => false, 'message' => 'ID de promoción requerido'];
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
                $promocion = $controller->getById($id);
                $response = [
                    'success' => !empty($promocion),
                    'promocion' => $promocion
                ];
            } else {
                $response = ['success' => false, 'message' => 'ID de promoción requerido'];
            }
        } else {
            // Obtener todas las promociones
            $promociones = $controller->getActivas();
            $response = [
                'success' => true,
                'promociones' => $promociones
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