<?php
// Configuración de Yape para la barbería
// Archivo: cliente/app/config/yape_config.php

// IMPORTANTE: Reemplaza estos valores con tu información real de Yape

// Número de teléfono asociado a tu cuenta Yape (sin espacios ni guiones)
define('YAPE_PHONE_NUMBER', '987654321'); // Cambiar por tu número real

// Nombre del comercio que aparecerá en Yape
define('YAPE_BUSINESS_NAME', 'Barbería Menspire Garston');

// Mensaje adicional que se puede incluir en los pagos
define('YAPE_DEFAULT_MESSAGE', 'Pago por servicios de barbería');

// Configuración para desarrollo/producción
define('YAPE_ENABLED', true); // Cambiar a false para deshabilitar pagos Yape

// URLs de respaldo en caso de que Yape no esté disponible
define('YAPE_FALLBACK_URL', 'https://yape.com.pe/');

/**
 * Función para obtener la configuración de Yape
 */
function getYapeConfig() {
    return [
        'phone' => YAPE_PHONE_NUMBER,
        'business_name' => YAPE_BUSINESS_NAME,
        'default_message' => YAPE_DEFAULT_MESSAGE,
        'enabled' => YAPE_ENABLED,
        'fallback_url' => YAPE_FALLBACK_URL
    ];
}

/**
 * Función para validar si Yape está configurado correctamente
 */
function isYapeConfigured() {
    return YAPE_ENABLED && 
           strlen(YAPE_PHONE_NUMBER) === 9 && 
           is_numeric(YAPE_PHONE_NUMBER);
}
?> 