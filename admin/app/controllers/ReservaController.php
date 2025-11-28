<?php
require_once __DIR__ . '/../models/Reserva.php';
require_once __DIR__ . '/AuthController.php';

class ReservaController {
    private $reservaModel;
    private $authController;

    public function __construct() {
        $this->reservaModel = new Reserva();
        $this->authController = new AuthController();
        $this->authController->requireAuth();
    }

    public function index() {
        $reservas = $this->reservaModel->getAll();
        $estadisticasRaw = $this->reservaModel->getEstadisticas();
        $estadisticas = [
            'total' => 0,
            'pendientes' => 0,
            'completadas' => 0,
            'canceladas' => 0
        ];
        foreach ($estadisticasRaw as $row) {
            $estadisticas['total'] += $row['total'];
            if ($row['estado'] === 'pendiente') $estadisticas['pendientes'] = $row['total'];
            if ($row['estado'] === 'completada') $estadisticas['completadas'] = $row['total'];
            if ($row['estado'] === 'cancelada') $estadisticas['canceladas'] = $row['total'];
        }
        $barberos = $this->reservaModel->getBarberos();
        
        return [
            'reservas' => $reservas,
            'estadisticas' => $estadisticas,
            'barberos' => $barberos
        ];
    }

    public function completarReserva($id) {
        return $this->reservaModel->updateEstado($id, 'completada');
    }

    public function cancelarReserva($id) {
        return $this->reservaModel->updateEstado($id, 'cancelada');
    }

    public function getReserva($id) {
        return $this->reservaModel->getById($id);
    }

    public function getAllReservas() {
        return $this->reservaModel->getAll();
    }

    public function updateEstado($id, $estado) {
        $estadosValidos = ['pendiente', 'confirmada', 'completada', 'cancelada'];
        
        if (!in_array($estado, $estadosValidos)) {
            return false;
        }

        return $this->reservaModel->updateEstado($id, $estado);
    }

    public function getById($id) {
        return $this->reservaModel->getById($id);
    }

    public function getByEstado($estado) {
        return $this->reservaModel->getByEstado($estado);
    }

    public function getEstadisticas() {
        return $this->reservaModel->getEstadisticas();
    }
}
?> 