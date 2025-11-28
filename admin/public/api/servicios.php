<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../app/controllers/ServicioController.php';

$controller = new ServicioController();

// Obtener datos de la petición
$input = json_decode(file_get_contents('php://input'), true);
$action = $_GET['action'] ?? $_POST['action'] ?? '';

try {
    switch ($action) {
        case 'get':
            $id = $_GET['id'] ?? 0;
            $servicio = $controller->getById($id);
            if ($servicio) {
                echo json_encode(['success' => true, 'servicio' => $servicio]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Servicio no encontrado']);
            }
            break;

        case 'create':
            $result = $controller->create($_POST);
            echo json_encode($result);
            break;

        case 'update':
            $id = $_POST['id'] ?? 0;
            $result = $controller->update($id, $_POST);
            echo json_encode($result);
            break;

        case 'delete':
            $id = $input['id'] ?? 0;
            $result = $controller->delete($id);
            echo json_encode($result);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error interno: ' . $e->getMessage()]);
}
?> 