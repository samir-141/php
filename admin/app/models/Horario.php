<?php
require_once __DIR__ . '/../config/database.php';

class Horario {
    private $conn;
    private $table_name = "horarios";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY hora_inicio ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function limpiarHorarios() {
        $query = "DELETE FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        return $stmt->execute();
    }

    public function insertarIntervalo($hora_inicio, $hora_fin) {
        $query = "INSERT INTO " . $this->table_name . " (hora_inicio, hora_fin, activo) VALUES (?, ?, 1)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$hora_inicio, $hora_fin]);
    }
}
?> 