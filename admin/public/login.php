<?php
require_once __DIR__ . '/../app/controllers/AuthController.php';

$authController = new AuthController();

// Si ya está autenticado, redirigir al dashboard
if ($authController->isAuthenticated()) {
    header('Location: dashboard.php');
    exit;
}

// Incluir la vista de login
include __DIR__ . '/../app/views/login.php';
?> 