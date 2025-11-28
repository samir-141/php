<?php
require_once __DIR__ . '/../config/database.php';

class Dashboard {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getReservasHoy() {
        $query = "SELECT COUNT(*) as total FROM reservas WHERE DATE(fecha) = CURDATE()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch()['total'];
    }

    public function getReservasAyer() {
        $query = "SELECT COUNT(*) as total FROM reservas WHERE DATE(fecha) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch()['total'];
    }

    public function getIngresosHoy() {
        $query = "SELECT COALESCE(SUM(total), 0) as total FROM reservas 
                  WHERE DATE(fecha) = CURDATE() AND estado IN ('completada', 'confirmada')";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch()['total'];
    }

    public function getIngresosAyer() {
        $query = "SELECT COALESCE(SUM(total), 0) as total FROM reservas 
                  WHERE DATE(fecha) = DATE_SUB(CURDATE(), INTERVAL 1 DAY) AND estado = 'completada'";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch()['total'];
    }

    public function getIngresosMes() {
        $query = "SELECT COALESCE(SUM(total), 0) as total FROM reservas 
                  WHERE MONTH(fecha) = MONTH(CURDATE()) 
                  AND YEAR(fecha) = YEAR(CURDATE()) 
                  AND estado IN ('completada', 'confirmada')";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch()['total'];
    }

    public function getClientesNuevos() {
        $query = "SELECT COUNT(*) as total FROM clientes WHERE DATE(fecha_registro) = CURDATE()";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch()['total'];
    }

    public function getClientesAyer() {
        $query = "SELECT COUNT(*) as total FROM clientes WHERE DATE(fecha_registro) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch()['total'];
    }

    public function getServiciosActivos() {
        $query = "SELECT COUNT(*) as total FROM servicios WHERE activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch()['total'];
    }

    public function getReservasPorSemana() {
        $query = "SELECT 
                    DAYNAME(fecha) as dia,
                    COUNT(*) as total
                  FROM reservas 
                  WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                  GROUP BY fecha, DAYNAME(fecha)
                  ORDER BY fecha";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDistribucionServicios() {
        $query = "SELECT 
                    s.nombre,
                    COUNT(rs.servicio_id) as total
                  FROM servicios s
                  LEFT JOIN reservas_servicios rs ON s.id = rs.servicio_id
                  LEFT JOIN reservas r ON rs.reserva_id = r.id
                  WHERE s.activo = 1 AND (r.estado = 'completada' OR r.estado IS NULL)
                  GROUP BY s.id, s.nombre
                  ORDER BY total DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getProximasReservas() {
        $query = "SELECT 
                    r.id,
                    r.codigo_reserva,
                    c.nombre as cliente,
                    b.nombre as barbero,
                    r.fecha,
                    r.hora_inicio,
                    r.hora_fin,
                    r.total,
                    r.estado,
                    GROUP_CONCAT(s.nombre SEPARATOR ', ') as servicios
                  FROM reservas r
                  LEFT JOIN clientes c ON r.cliente_id = c.id
                  LEFT JOIN barberos b ON r.barbero_id = b.id
                  LEFT JOIN reservas_servicios rs ON r.id = rs.reserva_id
                  LEFT JOIN servicios s ON rs.servicio_id = s.id
                  WHERE r.fecha >= CURDATE() AND r.estado IN ('pendiente', 'confirmada')
                  GROUP BY r.id
                  ORDER BY r.fecha, r.hora_inicio
                  LIMIT 10";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getActividadReciente() {
        $query = "SELECT 
                    'reserva_completada' as tipo,
                    CONCAT('Reserva completada - ', c.nombre) as descripcion,
                    r.fecha_actualizacion as fecha
                  FROM reservas r
                  LEFT JOIN clientes c ON r.cliente_id = c.id
                  WHERE r.estado = 'completada' AND r.fecha_actualizacion >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                  
                  UNION ALL
                  
                  SELECT 
                    'nuevo_cliente' as tipo,
                    CONCAT('Nuevo cliente registrado - ', nombre) as descripcion,
                    fecha_registro as fecha
                  FROM clientes
                  WHERE fecha_registro >= DATE_SUB(NOW(), INTERVAL 24 HOUR)
                  
                  ORDER BY fecha DESC
                  LIMIT 10";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getEventosCalendario() {
        $query = "SELECT 
                    r.id,
                    CONCAT(c.nombre, ' - ', GROUP_CONCAT(s.nombre SEPARATOR ', ')) as title,
                    CONCAT(r.fecha, 'T', r.hora_inicio) as start,
                    CONCAT(r.fecha, 'T', r.hora_fin) as end,
                    CASE 
                        WHEN r.estado = 'completada' THEN '#10b981'
                        WHEN r.estado = 'confirmada' THEN '#d97706'
                        WHEN r.estado = 'pendiente' THEN '#3b82f6'
                        ELSE '#6b7280'
                    END as backgroundColor,
                    CASE 
                        WHEN r.estado = 'completada' THEN '#10b981'
                        WHEN r.estado = 'confirmada' THEN '#d97706'
                        WHEN r.estado = 'pendiente' THEN '#3b82f6'
                        ELSE '#6b7280'
                    END as borderColor,
                    r.fecha as fecha,
                    CONCAT(SUBSTRING(r.hora_inicio, 1, 5), ' - ', SUBSTRING(r.hora_fin, 1, 5)) as hora,
                    c.nombre as cliente,
                    b.nombre as barbero
                  FROM reservas r
                  LEFT JOIN clientes c ON r.cliente_id = c.id
                  LEFT JOIN barberos b ON r.barbero_id = b.id
                  LEFT JOIN reservas_servicios rs ON r.id = rs.reserva_id
                  LEFT JOIN servicios s ON rs.servicio_id = s.id
                  WHERE r.fecha >= CURDATE() AND r.fecha <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                  GROUP BY r.id
                  ORDER BY r.fecha, r.hora_inicio";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?> 