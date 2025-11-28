<?php
// API para obtener configuración de Yape
require_once '../../app/config/config.php';
require_once '../../app/config/yape_config.php';

header('Content-Type: application/json');

try {
    // Verificar si Yape está habilitado y configurado
    $yapeConfig = getYapeConfig();
    $isConfigured = isYapeConfigured();
    
    if (!$yapeConfig['enabled']) {
        echo json_encode([
            'success' => false,
            'message' => 'Yape no está habilitado',
            'enabled' => false
        ]);
        exit;
    }
    
    if (!$isConfigured) {
        echo json_encode([
            'success' => false,
            'message' => 'Yape no está configurado correctamente',
            'enabled' => false
        ]);
        exit;
    }
    
    // Devolver configuración (sin exponer datos sensibles completamente)
    echo json_encode([
        'success' => true,
        'enabled' => true,
        'config' => [
            'phone' => $yapeConfig['phone'],
            'business_name' => $yapeConfig['business_name'],
            'default_message' => $yapeConfig['default_message']
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Error interno del servidor',
        'enabled' => false
    ]);
}
?> 