<?php
require_once __DIR__ . '/../config/database.php';

class Reporte {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Reportes Financieros
    public function getIngresosMensuales($mes = null, $año = null) {
        if (!$mes) $mes = date('m');
        if (!$año) $año = date('Y');
        
        $query = "SELECT 
                    DATE_FORMAT(fecha, '%Y-%m') as mes,
                    SUM(total) as ingresos,
                    COUNT(*) as total_reservas
                  FROM reservas 
                  WHERE estado = 'completada' 
                    AND MONTH(fecha) = :mes 
                    AND YEAR(fecha) = :anio
                  GROUP BY DATE_FORMAT(fecha, '%Y-%m')";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mes', $mes, PDO::PARAM_INT);
        $stmt->bindParam(':anio', $año, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getIngresosPorPeriodo($periodo = 'mes') {
        $query = "";
        
        switch ($periodo) {
            case 'semana':
                $query = "SELECT 
                            DATE(fecha) as fecha,
                            SUM(total) as ingresos,
                            COUNT(*) as reservas
                          FROM reservas 
                          WHERE estado = 'completada' 
                            AND fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                          GROUP BY DATE(fecha)
                          ORDER BY fecha";
                break;
            case 'mes':
                $query = "SELECT 
                            DATE_FORMAT(fecha, '%Y-%m-%d') as fecha,
                            SUM(total) as ingresos,
                            COUNT(*) as reservas
                          FROM reservas 
                          WHERE estado = 'completada' 
                            AND fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                          GROUP BY DATE(fecha)
                          ORDER BY fecha";
                break;
            case 'año':
                $query = "SELECT 
                            DATE_FORMAT(fecha, '%Y-%m') as fecha,
                            SUM(total) as ingresos,
                            COUNT(*) as reservas
                          FROM reservas 
                          WHERE estado = 'completada' 
                            AND fecha >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                          GROUP BY DATE_FORMAT(fecha, '%Y-%m')
                          ORDER BY fecha";
                break;
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTiposPago() {
        // Como no hay columna metodo_pago, retornamos datos básicos de reservas
        $query = "SELECT 
                    'Efectivo' as metodo_pago,
                    COUNT(*) as total,
                    SUM(total) as monto_total
                  FROM reservas 
                  WHERE estado = 'completada'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getDetalleIngresos($fechaInicio = null, $fechaFin = null) {
        if (!$fechaInicio) $fechaInicio = date('Y-m-01');
        if (!$fechaFin) $fechaFin = date('Y-m-t');
        
        $query = "SELECT 
                    DATE_FORMAT(r.fecha, '%Y-%m') as mes,
                    SUM(r.total) as total_ingresos,
                    COUNT(*) as total_reservas
                  FROM reservas r
                  WHERE r.estado = 'completada' 
                    AND r.fecha BETWEEN :fecha_inicio AND :fecha_fin
                  GROUP BY DATE_FORMAT(r.fecha, '%Y-%m')
                  ORDER BY mes DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fecha_inicio', $fechaInicio);
        $stmt->bindParam(':fecha_fin', $fechaFin);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Reportes de Servicios
    public function getServiciosMasPopulares($limite = 10) {
        $query = "SELECT 
                    s.nombre,
                    COUNT(rs.servicio_id) as total_reservas,
                    SUM(s.precio) as ingresos_generados
                  FROM servicios s
                  LEFT JOIN reservas_servicios rs ON s.id = rs.servicio_id
                  LEFT JOIN reservas r ON rs.reserva_id = r.id AND r.estado = 'completada'
                  WHERE s.activo = 1
                  GROUP BY s.id, s.nombre
                  ORDER BY total_reservas DESC
                  LIMIT :limite";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getServiciosPorBarbero() {
        $query = "SELECT 
                    b.nombre as barbero,
                    s.nombre as servicio,
                    COUNT(rs.servicio_id) as total_servicios
                  FROM barberos b
                  LEFT JOIN reservas r ON b.id = r.barbero_id AND r.estado = 'completada'
                  LEFT JOIN reservas_servicios rs ON r.id = rs.reserva_id
                  LEFT JOIN servicios s ON rs.servicio_id = s.id
                  WHERE b.activo = 1
                  GROUP BY b.id, b.nombre, s.id, s.nombre
                  ORDER BY b.nombre, total_servicios DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Reportes de Clientes
    public function getClientesMasFrecuentes($limite = 10) {
        $query = "SELECT 
                    c.nombre,
                    c.email,
                    COUNT(r.id) as total_reservas,
                    COALESCE(SUM(r.total), 0) as total_gastado,
                    MAX(r.fecha) as ultima_visita
                  FROM clientes c
                  LEFT JOIN reservas r ON c.id = r.cliente_id AND r.estado = 'completada'
                  GROUP BY c.id, c.nombre, c.email
                  ORDER BY total_reservas DESC
                  LIMIT :limite";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getClientesNuevosPorPeriodo($periodo = 'mes') {
        $query = "";
        
        switch ($periodo) {
            case 'semana':
                $query = "SELECT 
                            DATE(fecha_registro) as fecha,
                            COUNT(*) as nuevos_clientes
                          FROM clientes 
                          WHERE fecha_registro >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                          GROUP BY DATE(fecha_registro)
                          ORDER BY fecha";
                break;
            case 'mes':
                $query = "SELECT 
                            DATE_FORMAT(fecha_registro, '%Y-%m-%d') as fecha,
                            COUNT(*) as nuevos_clientes
                          FROM clientes 
                          WHERE fecha_registro >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                          GROUP BY DATE(fecha_registro)
                          ORDER BY fecha";
                break;
            case 'año':
                $query = "SELECT 
                            DATE_FORMAT(fecha_registro, '%Y-%m') as fecha,
                            COUNT(*) as nuevos_clientes
                          FROM clientes 
                          WHERE fecha_registro >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                          GROUP BY DATE_FORMAT(fecha_registro, '%Y-%m')
                          ORDER BY fecha";
                break;
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Reportes de Barberos
    public function getRendimientoBarberos($fechaInicio = null, $fechaFin = null) {
        if (!$fechaInicio) $fechaInicio = date('Y-m-01');
        if (!$fechaFin) $fechaFin = date('Y-m-t');
        
        $query = "SELECT 
                    b.nombre,
                    COUNT(r.id) as total_reservas,
                    COALESCE(SUM(r.total), 0) as ingresos_generados,
                    COALESCE(AVG(r.total), 0) as promedio_por_reserva,
                    COUNT(DISTINCT r.cliente_id) as clientes_unicos
                  FROM barberos b
                  LEFT JOIN reservas r ON b.id = r.barbero_id 
                    AND r.estado = 'completada'
                    AND r.fecha BETWEEN :fecha_inicio AND :fecha_fin
                  WHERE b.activo = 1
                  GROUP BY b.id, b.nombre
                  ORDER BY ingresos_generados DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':fecha_inicio', $fechaInicio);
        $stmt->bindParam(':fecha_fin', $fechaFin);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getHorariosMasDemandados() {
        $query = "SELECT 
                    h.hora_inicio,
                    h.hora_fin,
                    COUNT(r.id) as total_reservas
                  FROM horarios h
                  LEFT JOIN reservas r ON h.hora_inicio = r.hora_inicio AND r.estado = 'completada'
                  WHERE h.activo = 1
                  GROUP BY h.id, h.hora_inicio, h.hora_fin
                  ORDER BY total_reservas DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Estadísticas Generales
    public function getEstadisticasGenerales() {
        $query = "SELECT 
                    (SELECT COUNT(*) FROM clientes) as total_clientes,
                    (SELECT COUNT(*) FROM barberos WHERE activo = 1) as total_barberos,
                    (SELECT COUNT(*) FROM servicios WHERE activo = 1) as total_servicios,
                    (SELECT COUNT(*) FROM reservas WHERE estado = 'completada') as total_reservas_completadas,
                    (SELECT COALESCE(SUM(total), 0) FROM reservas WHERE estado = 'completada') as ingresos_totales,
                    (SELECT COUNT(*) FROM reservas WHERE estado = 'pendiente') as reservas_pendientes,
                    (SELECT COUNT(*) FROM reservas WHERE estado = 'cancelada') as reservas_canceladas";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getTendenciasMensuales() {
        $query = "SELECT 
                    DATE_FORMAT(fecha, '%Y-%m') as mes,
                    COUNT(*) as total_reservas,
                    COALESCE(SUM(total), 0) as ingresos,
                    COUNT(DISTINCT cliente_id) as clientes_unicos
                  FROM reservas 
                  WHERE estado = 'completada'
                    AND fecha >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
                  GROUP BY DATE_FORMAT(fecha, '%Y-%m')
                  ORDER BY mes";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?> 