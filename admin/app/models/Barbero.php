<?php
require_once __DIR__ . '/../config/database.php';

class Barbero
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll()
    {
        $query = "SELECT * FROM barberos ORDER BY nombre ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id)
    {
        $query = "SELECT * FROM barberos WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getActivos()
    {
        $query = "SELECT * FROM barberos WHERE activo = 1 ORDER BY nombre ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDisponibles()
    {
        $query = "SELECT * FROM barberos WHERE activo = 1 AND disponible = 1 ORDER BY nombre ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        try {
            $nombre = trim($data['nombre'] ?? '');
            if (empty($nombre)) {
                throw new Exception("El nombre es obligatorio.");
            }
            if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]{2,60}$/', $nombre)) {
                throw new Exception("El nombre solo puede contener letras y espacios, también debe tener al menos 2 caracteres.");
            }

            // 2. Validar email
            $email = trim($data['email'] ?? '');
            if (!preg_match('/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/', $email)) {
                throw new Exception('El formato del correo electrónico no es válido.');
            }

            // 3. Validar teléfono
            $telefono = trim($data['telefono'] ?? '');
            if (preg_match('/^\+51/', $telefono)) {
                // Perú
                if (!preg_match('/^\+51\d{9}$/', preg_replace('/[^\d+]/', '', $telefono))) {
                    throw new Exception('En Perú, el número debe tener 9 dígitos después del código +51.');
                }
            } else if (!preg_match('/^\+[1-9]\d{0,2}([-\s]?\d){7,14}$/', $telefono)) {
                throw new Exception('El número de teléfono no es válido. Debe incluir el código de país seguido del número (ejemplo: +52 55 1432 5528 o +51 927 206 621).');
            }

            $query = "INSERT INTO barberos (nombre, email, telefono, imagen, especialidad, disponible, activo) 
                      VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                $data['nombre'],
                $data['email'] ?? null,
                $data['telefono'] ?? null,
                $data['imagen'] ?? null,
                $data['especialidad'] ?? null,
                isset($data['disponible']) ? 1 : 0,
                isset($data['activo']) ? 1 : 0
            ]);

            $barberoId = $this->conn->lastInsertId();
            return ['success' => true, 'id' => $barberoId, 'message' => 'Barbero creado correctamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al crear el barbero: ' . $e->getMessage()];
        }
    }

    public function update($id, $data)
    {
        try {
            $query = "UPDATE barberos SET nombre = ?, email = ?, telefono = ?, imagen = ?, 
                      especialidad = ?, disponible = ?, activo = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                $data['nombre'],
                $data['email'] ?? null,
                $data['telefono'] ?? null,
                $data['imagen'] ?? null,
                $data['especialidad'] ?? null,
                isset($data['disponible']) ? 1 : 0,
                isset($data['activo']) ? 1 : 0,
                $id
            ]);

            return ['success' => true, 'message' => 'Barbero actualizado correctamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al actualizar el barbero: ' . $e->getMessage()];
        }
    }

    public function delete($id)
    {
        try {
            $query = "DELETE FROM barberos WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);

            return ['success' => true, 'message' => 'Barbero eliminado correctamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al eliminar el barbero: ' . $e->getMessage()];
        }
    }

    public function updateStatus($id, $activo)
    {
        try {
            $query = "UPDATE barberos SET activo = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$activo ? 1 : 0, $id]);

            return ['success' => true, 'message' => 'Estado del barbero actualizado correctamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al actualizar el estado: ' . $e->getMessage()];
        }
    }

    public function updateDisponibilidad($id, $disponible)
    {
        try {
            $query = "UPDATE barberos SET disponible = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$disponible ? 1 : 0, $id]);

            return ['success' => true, 'message' => 'Disponibilidad actualizada correctamente'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al actualizar la disponibilidad: ' . $e->getMessage()];
        }
    }

    public function getEstadisticas()
    {
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN activo = 1 THEN 1 ELSE 0 END) as activos,
                    SUM(CASE WHEN disponible = 1 THEN 1 ELSE 0 END) as disponibles
                  FROM barberos";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch();
    }
}
?>