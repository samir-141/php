<?php
require_once __DIR__ . '/../config/database.php';

class Servicio {
    private $conn;
    private $table_name = "servicios";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT s.*, cs.nombre as categoria_nombre 
                  FROM " . $this->table_name . " s
                  LEFT JOIN categorias_servicios cs ON s.categoria_id = cs.id
                  WHERE s.activo = 1
                  ORDER BY s.nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nombre, descripcion, precio, duracion, categoria_id, activo) 
                  VALUES (:nombre, :descripcion, :precio, :duracion, :categoria_id, 1)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nombre", $data['nombre']);
        $stmt->bindParam(":descripcion", $data['descripcion']);
        $stmt->bindParam(":precio", $data['precio']);
        $stmt->bindParam(":duracion", $data['duracion']);
        $stmt->bindParam(":categoria_id", $data['categoria_id']);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET nombre = :nombre, descripcion = :descripcion, 
                      precio = :precio, duracion = :duracion, 
                      categoria_id = :categoria_id
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":nombre", $data['nombre']);
        $stmt->bindParam(":descripcion", $data['descripcion']);
        $stmt->bindParam(":precio", $data['precio']);
        $stmt->bindParam(":duracion", $data['duracion']);
        $stmt->bindParam(":categoria_id", $data['categoria_id']);
        
        return $stmt->execute();
    }

    public function delete($id) {
        $query = "UPDATE " . $this->table_name . " SET activo = 0 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function getCategorias() {
        $query = "SELECT * FROM categorias_servicios WHERE activo = 1 ORDER BY nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?> 