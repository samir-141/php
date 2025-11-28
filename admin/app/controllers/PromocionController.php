<?php
require_once __DIR__ . '/../models/Promocion.php';
require_once __DIR__ . '/AuthController.php';

class PromocionController {
    private $promocionModel;
    private $authController;

    public function __construct() {
        $this->promocionModel = new Promocion();
        $this->authController = new AuthController();
        $this->authController->requireAuth();
    }

    public function index() {
        $promociones = $this->promocionModel->getAll();
        $servicios = $this->promocionModel->getServicios();
        
        return [
            'admin' => $this->authController->getCurrentAdmin(),
            'promociones' => $promociones,
            'servicios' => $servicios
        ];
    }

    public function create($data) {
        return $this->promocionModel->create($data);
    }

    public function update($id, $data) {
        return $this->promocionModel->update($id, $data);
    }

    public function delete($id) {
        return $this->promocionModel->delete($id);
    }

    public function getById($id) {
        return $this->promocionModel->getById($id);
    }

    public function getActivas() {
        return $this->promocionModel->getActivas();
    }
}
?> 