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
    // Validar parámetros
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        throw new Exception('ID de promoción es requerido');
    }

    $promocionId = (int)$_GET['id'];

    // Obtener conexión a la base de datos
    $db = Database::getInstance()->getConnection();
    
    // Consultar la promoción
    $stmt = $db->prepare("
        SELECT * FROM promociones 
        WHERE id = ? 
        AND fecha_inicio <= CURDATE() 
        AND fecha_fin >= CURDATE() 
        AND activa = 1
    ");
    $stmt->execute([$promocionId]);
    $promocion = $stmt->fetch();

    if (!$promocion) {
        throw new Exception('Promoción no encontrada o no está activa');
    }

    // Respuesta exitosa
    echo json_encode($promocion);

} catch (Exception $e) {
    http_response_code(404);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?> 