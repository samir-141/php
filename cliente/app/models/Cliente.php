<?php
class Cliente {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function obtenerCliente($id) {
        $stmt = $this->db->prepare("SELECT * FROM clientes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function crearCliente($datos) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO clientes (nombre, email, telefono, fecha_registro) 
                VALUES (?, ?, ?, NOW())
            ");
            $result = $stmt->execute([
                $datos['nombre'],
                $datos['email'],
                $datos['telefono']
            ]);
            
            if ($result) {
                return $this->db->lastInsertId();
            }
            return false;
        } catch (Exception $e) {
            throw new Exception("Error al crear cliente: " . $e->getMessage());
        }
    }

    public function actualizarCliente($id, $datos) {
        $stmt = $this->db->prepare("
            UPDATE clientes 
            SET nombre = ?, email = ?, telefono = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $datos['nombre'],
            $datos['email'],
            $datos['telefono'],
            $id
        ]);
    }

    public function buscarClientePorEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM clientes WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function buscarClientePorEmailYNombre($email, $nombre) {
        $stmt = $this->db->prepare("SELECT * FROM clientes WHERE email = ? AND nombre = ?");
        $stmt->execute([$email, $nombre]);
        return $stmt->fetch();
    }

    public function verificarClienteExistente($email, $nombre, $telefono) {
        $stmt = $this->db->prepare("
            SELECT * FROM clientes 
            WHERE email = ? AND nombre = ? AND telefono = ?
        ");
        $stmt->execute([$email, $nombre, $telefono]);
        return $stmt->fetch();
    }

    public function obtenerReservasCliente($clienteId) {
        $stmt = $this->db->prepare("
            SELECT r.*, s.nombre as servicio_nombre, b.nombre as barbero_nombre
            FROM reservas r
            JOIN servicios s ON r.servicio_id = s.id
            LEFT JOIN barberos b ON r.barbero_id = b.id
            WHERE r.cliente_id = ?
            ORDER BY r.fecha DESC, r.hora_inicio DESC
        ");
        $stmt->execute([$clienteId]);
        return $stmt->fetchAll();
    }
} 