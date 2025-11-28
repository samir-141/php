<?php
require_once __DIR__ . '/../models/Servicio.php';
require_once __DIR__ . '/AuthController.php';

class ServicioController {
    private $servicioModel;
    private $authController;

    public function __construct() {
        $this->servicioModel = new Servicio();
        $this->authController = new AuthController();
        $this->authController->requireAuth();
    }

    public function getCurrentAdmin() {
        return $this->authController->getCurrentAdmin();
    }

    public function index() {
        $servicios = $this->servicioModel->getAll();
        $categorias = $this->servicioModel->getCategorias();
        
        return [
            'servicios' => $servicios,
            'categorias' => $categorias
        ];
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'precio' => $_POST['precio'] ?? 0,
                'duracion' => $_POST['duracion'] ?? 30,
                'categoria_id' => $_POST['categoria_id'] ?? null
            ];

            // Validación básica
            if (empty($data['nombre']) || empty($data['descripcion'])) {
                return ['success' => false, 'message' => 'Nombre y descripción son requeridos'];
            }

            if ($this->servicioModel->create($data)) {
                return ['success' => true, 'message' => 'Servicio creado exitosamente'];
            } else {
                return ['success' => false, 'message' => 'Error al crear el servicio'];
            }
        }

        $categorias = $this->servicioModel->getCategorias();
        return ['categorias' => $categorias];
    }

    public function update($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nombre' => $_POST['nombre'] ?? '',
                'descripcion' => $_POST['descripcion'] ?? '',
                'precio' => $_POST['precio'] ?? 0,
                'duracion' => $_POST['duracion'] ?? 30,
                'categoria_id' => $_POST['categoria_id'] ?? null
            ];

            // Validación básica
            if (empty($data['nombre']) || empty($data['descripcion'])) {
                return ['success' => false, 'message' => 'Nombre y descripción son requeridos'];
            }

            if ($this->servicioModel->update($id, $data)) {
                return ['success' => true, 'message' => 'Servicio actualizado exitosamente'];
            } else {
                return ['success' => false, 'message' => 'Error al actualizar el servicio'];
            }
        }

        $servicio = $this->servicioModel->getById($id);
        $categorias = $this->servicioModel->getCategorias();
        
        return [
            'servicio' => $servicio,
            'categorias' => $categorias
        ];
    }

    public function delete($id) {
        if ($this->servicioModel->delete($id)) {
            return ['success' => true, 'message' => 'Servicio eliminado exitosamente'];
        } else {
            return ['success' => false, 'message' => 'Error al eliminar el servicio'];
        }
    }

    public function getById($id) {
        return $this->servicioModel->getById($id);
    }
}
?> 