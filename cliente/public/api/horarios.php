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
require_once ROOT_PATH . '/app/models/Reserva.php';

try {
    // Validar parámetros
    if (!isset($_GET['fecha'])) {
        throw new Exception('Fecha es requerida');
    }

    $fecha = $_GET['fecha'];
    $barberoId = isset($_GET['barbero_id']) && !empty($_GET['barbero_id']) ? $_GET['barbero_id'] : null;

    // Validar formato de fecha
    if (!DateTime::createFromFormat('Y-m-d', $fecha)) {
        throw new Exception('Formato de fecha inválido');
    }

    // Validar que la fecha no sea anterior a hoy
    if ($fecha < date('Y-m-d')) {
        throw new Exception('No se pueden reservar fechas pasadas');
    }

    // Crear instancia del modelo
    $reservaModel = new Reserva();
    
    // Obtener horarios disponibles
    $horarios = $reservaModel->obtenerHorariosDisponibles($fecha, $barberoId);

    // Respuesta exitosa
    echo json_encode([
        'success' => true,
        'horarios' => $horarios,
        'fecha' => $fecha,
        'barbero_id' => $barberoId
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?> 