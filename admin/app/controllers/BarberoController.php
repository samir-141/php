<?php
require_once __DIR__ . '/../models/Barbero.php';
require_once __DIR__ . '/AuthController.php';

class BarberoController
{
    private $barberoModel;
    private $authController;

    public function __construct()
    {
        $this->barberoModel = new Barbero();
        $this->authController = new AuthController();
        $this->authController->requireAuth();
    }

    // -------------------- VALIDACIÓN --------------------
    private function validateData($data)
    {
        $nombre = $data['nombre'] ?? '';
        $email = $data['email'] ?? '';
        $telefono = $data['telefono'] ?? '';
        $especialidad = $data['especialidad'] ?? '';

        // Campos obligatorios
        if (empty($nombre) || empty($email) || empty($telefono)) {
            throw new Exception('Todos los campos son requeridos');
        }
        if (!preg_match('/^([A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)(\s[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)*$/u', $nombre)) {
            throw new Exception('El nombre solo puede contener letras y espacios, y debe tener al menos 2 caracteres. Además de que cada palabra debe empezar con mayúsculas');
        }

        if (!preg_match('/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/', $email)) {
            throw new Exception('El formato del correo electrónico no es válido.');
        }
        if (preg_match('/^\+51/', $telefono)) {
            // Perú
            if (!preg_match('/^\+51\d{9}$/', preg_replace('/[^\d+]/', '', $telefono))) {
                throw new Exception('En Perú, el número debe tener 9 dígitos después del código +51.');
            }
        } else if (!preg_match('/^\+[1-9]\d{0,2}([-\s]?\d){7,14}$/', $telefono)) {
            throw new Exception('El número de teléfono no es válido. Debe incluir el código de país seguido del número (ejemplo: +52 55 1432 5528 o +51 927 206 621).');
        }
    }

    // CRUD 
    public function index()
    {
        $barberos = $this->barberoModel->getAll();
        return [
            'admin' => $this->authController->getCurrentAdmin(),
            'barberos' => $barberos
        ];
    }

    public function create($data)
    {
        $this->validateData($data); // La Exception detiene la ejecución
        return $this->barberoModel->create($data);
    }

    public function update($id, $data)
    {
        $this->validateData($data);
        return $this->barberoModel->update($id, $data);
    }

    public function delete($id)
    {
        return $this->barberoModel->delete($id);
    }

    public function getById($id)
    {
        return $this->barberoModel->getById($id);
    }

    public function toggleStatus($id, $activo)
    {
        return $this->barberoModel->updateStatus($id, $activo);
    }

    public function getActivos()
    {
        return $this->barberoModel->getActivos();
    }

    public function getDisponibles()
    {
        return $this->barberoModel->getDisponibles();
    }
}
?>