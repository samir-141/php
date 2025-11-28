<?php
require_once __DIR__ . '/../../app/controllers/BarberoController.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';

// Verificar autenticación
$authController = new AuthController();
$authController->requireAuth();

$controller = new BarberoController();

// Obtener método HTTP y datos
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true);

// Si no hay datos JSON, usar POST data
if (!$input && $method === 'POST') {
    $input = $_POST;
}

$response = ['success' => false, 'message' => 'Acción no válida'];

try {
    if ($method === 'POST') {
        $input = $input ?: $_POST;
        $action = $input['action'] ?? $_POST['action'] ?? '';

        switch ($action) {
            case 'create':
                $result = $controller->create($input);
                $response = [
                    'success' => true,
                    'message' => 'Barbero creado correctamente',
                    'data' => $result
                ];
                break;

            case 'update':
                $id = $input['id'] ?? $_POST['id'] ?? 0;
                if (!$id)
                    throw new Exception('ID de barbero requerido');
                $result = $controller->update($id, $input);
                $response = [
                    'success' => true,
                    'message' => 'Barbero actualizado correctamente',
                    'data' => $result
                ];
                break;

            case 'delete':
                $id = $input['id'] ?? $_POST['id'] ?? 0;
                if (!$id)
                    throw new Exception('ID de barbero requerido');
                $controller->delete($id);
                $response = [
                    'success' => true,
                    'message' => 'Barbero eliminado correctamente'
                ];
                break;

            case 'toggleStatus':
                $id = $input['id'] ?? $_POST['id'] ?? 0;
                $activo = $input['activo'] ?? $_POST['activo'] ?? false;
                if (!$id)
                    throw new Exception('ID de barbero requerido');
                $controller->toggleStatus($id, $activo);
                $response = [
                    'success' => true,
                    'message' => 'Estado actualizado correctamente'
                ];
                break;

            case 'get':
                $id = $_GET['id'] ?? 0;
                if (!$id)
                    throw new Exception('ID de barbero requerido');
                $barbero = $controller->getById($id);
                $response = [
                    'success' => !empty($barbero),
                    'barbero' => $barbero
                ];
                break;

            default:
                throw new Exception('Acción no reconocida');
        }

    } elseif ($method === 'GET') {
        $action = $_GET['action'] ?? '';
        if ($action === 'get') {
            $id = $_GET['id'] ?? 0;
            if (!$id)
                throw new Exception('ID de barbero requerido');
            $barbero = $controller->getById($id);
            $response = [
                'success' => !empty($barbero),
                'barbero' => $barbero
            ];
        } else {
            // todos los barberos activos
            $barberos = $controller->getActivos();
            $response = [
                'success' => true,
                'barberos' => $barberos
            ];
        }
    }

} catch (Exception $e) {
    // errores
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];
}

// Enviar respuesta JSON
header('Content-Type: application/json');
echo json_encode($response);
?>