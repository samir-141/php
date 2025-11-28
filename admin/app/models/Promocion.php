<?php
require_once __DIR__ . '/../config/database.php';

class Promocion {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT * FROM promociones ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT * FROM promociones WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getActivas() {
        $query = "SELECT * FROM promociones WHERE activa = 1 AND fecha_fin >= CURDATE() ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getServicios() {
        $query = "SELECT id, nombre, precio FROM servicios WHERE activo = 1 ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($data) {
        try {
            $this->conn->beginTransaction();

            $query = "INSERT INTO promociones (titulo, descripcion, imagen_url, descuento_porcentaje, precio, fecha_inicio, fecha_fin, activa) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                $data['titulo'],
                $data['descripcion'],
                $data['imagen_url'] ?? null,
                $data['descuento_porcentaje'],
                $data['precio'],
                $data['fecha_inicio'],
                $data['fecha_fin'],
                $data['activa'] ?? 1
            ]);

            $promocionId = $this->conn->lastInsertId();

            // Asociar servicios si se proporcionan
            if (!empty($data['servicios']) && is_array($data['servicios'])) {
                $this->asociarServicios($promocionId, $data['servicios']);
            }

            $this->conn->commit();
            return ['success' => true, 'id' => $promocionId, 'message' => 'Promoción creada correctamente'];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return ['success' => false, 'message' => 'Error al crear la promoción: ' . $e->getMessage()];
        }
    }

    public function update($id, $data) {
        try {
            $this->conn->beginTransaction();

            $query = "UPDATE promociones SET titulo = ?, descripcion = ?, imagen_url = ?, descuento_porcentaje = ?, 
                      precio = ?, fecha_inicio = ?, fecha_fin = ?, activa = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([
                $data['titulo'],
                $data['descripcion'],
                $data['imagen_url'] ?? null,
                $data['descuento_porcentaje'],
                $data['precio'],
                $data['fecha_inicio'],
                $data['fecha_fin'],
                $data['activa'] ?? 1,
                $id
            ]);

            // Actualizar servicios asociados
            if (isset($data['servicios'])) {
                $this->eliminarServiciosAsociados($id);
                if (!empty($data['servicios']) && is_array($data['servicios'])) {
                    $this->asociarServicios($id, $data['servicios']);
                }
            }

            $this->conn->commit();
            return ['success' => true, 'message' => 'Promoción actualizada correctamente'];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return ['success' => false, 'message' => 'Error al actualizar la promoción: ' . $e->getMessage()];
        }
    }

    public function delete($id) {
        try {
            $this->conn->beginTransaction();

            // Eliminar servicios asociados
            $this->eliminarServiciosAsociados($id);

            // Eliminar la promoción
            $query = "DELETE FROM promociones WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);

            $this->conn->commit();
            return ['success' => true, 'message' => 'Promoción eliminada correctamente'];
        } catch (Exception $e) {
            $this->conn->rollBack();
            return ['success' => false, 'message' => 'Error al eliminar la promoción: ' . $e->getMessage()];
        }
    }

    private function asociarServicios($promocionId, $servicios) {
        $query = "INSERT INTO promociones_servicios (promocion_id, servicio_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        
        foreach ($servicios as $servicioId) {
            $stmt->execute([$promocionId, $servicioId]);
        }
    }

    private function eliminarServiciosAsociados($promocionId) {
        $query = "DELETE FROM promociones_servicios WHERE promocion_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$promocionId]);
    }

    public function getServiciosAsociados($promocionId) {
        $query = "SELECT s.id, s.nombre, s.precio 
                  FROM servicios s 
                  INNER JOIN promociones_servicios ps ON s.id = ps.servicio_id 
                  WHERE ps.promocion_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$promocionId]);
        return $stmt->fetchAll();
    }
}
?> 