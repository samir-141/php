<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../../app/models/Horario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

$hora_inicio = $_POST['hora_inicio'] ?? null;
$hora_fin = $_POST['hora_fin'] ?? null;

if (!$hora_inicio || !$hora_fin) {
    echo json_encode(['success' => false, 'message' => 'Faltan datos de horario']);
    exit;
}

try {
    $horarioModel = new Horario();
    $horarioModel->limpiarHorarios();

    $inicio = new DateTime($hora_inicio);
    $fin = new DateTime($hora_fin);

    if ($inicio >= $fin) {
        echo json_encode(['success' => false, 'message' => 'La hora de inicio debe ser menor que la de fin']);
        exit;
    }

    $intervalos = [];
    while ($inicio < $fin) {
        $siguiente = clone $inicio;
        $siguiente->modify('+1 hour');
        if ($siguiente > $fin) {
            $siguiente = $fin;
        }
        $horarioModel->insertarIntervalo($inicio->format('H:i:s'), $siguiente->format('H:i:s'));
        $inicio = $siguiente;
    }

    echo json_encode(['success' => true, 'message' => 'Horario actualizado correctamente']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
} 