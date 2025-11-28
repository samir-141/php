<?php
require_once __DIR__ . '/../config/database.php';

class Reserva {
    private $conn;
    private $table_name = "reservas";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT 
                    r.*,
                    c.nombre as cliente_nombre,
                    c.email as cliente_email,
                    c.telefono as cliente_telefono,
                    b.nombre as barbero_nombre,
                    GROUP_CONCAT(s.nombre SEPARATOR ', ') as servicios
                  FROM " . $this->table_name . " r
                  LEFT JOIN clientes c ON r.cliente_id = c.id
                  LEFT JOIN barberos b ON r.barbero_id = b.id
                  LEFT JOIN reservas_servicios rs ON r.id = rs.reserva_id
                  LEFT JOIN servicios s ON rs.servicio_id = s.id
                  GROUP BY r.id
                  ORDER BY r.fecha DESC, r.hora_inicio DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT 
                    r.*,
                    c.nombre as cliente_nombre,
                    c.email as cliente_email,
                    c.telefono as cliente_telefono,
                    b.nombre as barbero_nombre,
                    GROUP_CONCAT(s.nombre SEPARATOR ', ') as servicios
                  FROM " . $this->table_name . " r
                  LEFT JOIN clientes c ON r.cliente_id = c.id
                  LEFT JOIN barberos b ON r.barbero_id = b.id
                  LEFT JOIN reservas_servicios rs ON r.id = rs.reserva_id
                  LEFT JOIN servicios s ON rs.servicio_id = s.id
                  WHERE r.id = :id
                  GROUP BY r.id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function updateEstado($id, $estado) {
        $query = "UPDATE " . $this->table_name . " SET estado = :estado WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":estado", $estado);
        return $stmt->execute();
    }

    public function getByEstado($estado) {
        $query = "SELECT 
                    r.*,
                    c.nombre as cliente_nombre,
                    b.nombre as barbero_nombre,
                    GROUP_CONCAT(s.nombre SEPARATOR ', ') as servicios
                  FROM " . $this->table_name . " r
                  LEFT JOIN clientes c ON r.cliente_id = c.id
                  LEFT JOIN barberos b ON r.barbero_id = b.id
                  LEFT JOIN reservas_servicios rs ON r.id = rs.reserva_id
                  LEFT JOIN servicios s ON rs.servicio_id = s.id
                  WHERE r.estado = :estado
                  GROUP BY r.id
                  ORDER BY r.fecha, r.hora_inicio";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":estado", $estado);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getEstadisticas() {
        $query = "SELECT 
                    estado,
                    COUNT(*) as total
                  FROM " . $this->table_name . "
                  GROUP BY estado";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getBarberos() {
        $query = "SELECT id, nombre FROM barberos WHERE activo = 1 ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?> 