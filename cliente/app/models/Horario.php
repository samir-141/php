<?php
require_once __DIR__ . '/../config/database.php';

class Horario {
    private $db;
    private $table_name = "horarios";

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll() {
        // Verificar si existe la columna activo
        $hasActivoColumn = $this->hasActivoColumn();
        
        if ($hasActivoColumn) {
            $query = "SELECT * FROM " . $this->table_name . " WHERE activo = 1 ORDER BY hora_inicio ASC";
        } else {
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY hora_inicio ASC";
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    private function hasActivoColumn() {
        try {
            $stmt = $this->db->prepare("SHOW COLUMNS FROM " . $this->table_name . " LIKE 'activo'");
            $stmt->execute();
            return $stmt->fetch() !== false;
        } catch (Exception $e) {
            return false;
        }
    }
}
?> 