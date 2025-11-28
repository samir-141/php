<?php
class Reserva {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function crearReserva($datos) {
        try {
            $this->db->beginTransaction();

            // Validar datos requeridos
            $this->validarDatosReserva($datos);

            // Verificar que el cliente existe
            $stmt = $this->db->prepare("SELECT id FROM clientes WHERE id = ?");
            $stmt->execute([$datos['cliente_id']]);
            if (!$stmt->fetch()) {
                throw new Exception("Cliente no encontrado");
            }

            // Verificar disponibilidad
            if (!$this->verificarDisponibilidad($datos['fecha'], $datos['hora_inicio'], $datos['barbero_id'])) {
                throw new Exception("El horario seleccionado no está disponible");
            }

            // Obtener duración del servicio para calcular hora_fin
            $stmt = $this->db->prepare("SELECT duracion, precio FROM servicios WHERE id = ? AND activo = 1");
            $stmt->execute([$datos['servicio_id']]);
            $servicio = $stmt->fetch();
            
            if (!$servicio) {
                throw new Exception("Servicio no encontrado o inactivo");
            }
            
            $duracion = $servicio['duracion'];
            $horaFin = date('H:i:s', strtotime($datos['hora_inicio'] . ' +' . $duracion . ' minutes'));

            // Verificar barbero si se especifica
            if ($datos['barbero_id']) {
                $stmt = $this->db->prepare("SELECT id FROM barberos WHERE id = ? AND activo = 1");
                $stmt->execute([$datos['barbero_id']]);
                if (!$stmt->fetch()) {
                    throw new Exception("Barbero no encontrado o inactivo");
                }
            }

            // Generar código único de reserva
            $codigoReserva = $this->generarCodigoReserva();

            // Insertar la reserva
            $stmt = $this->db->prepare("
                INSERT INTO reservas (
                    cliente_id, barbero_id, fecha, hora_inicio, hora_fin, 
                    total, estado, notas, codigo_reserva, fecha_creacion
                ) VALUES (?, ?, ?, ?, ?, ?, 'pendiente', ?, ?, NOW())
            ");

            $result = $stmt->execute([
                $datos['cliente_id'],
                $datos['barbero_id'],
                $datos['fecha'],
                $datos['hora_inicio'],
                $horaFin,
                $datos['precio'],
                $datos['notas'],
                $codigoReserva
            ]);

            if (!$result) {
                throw new Exception("Error al insertar la reserva");
            }

            $reservaId = $this->db->lastInsertId();

            // Insertar en reservas_servicios
            $stmt = $this->db->prepare("INSERT INTO reservas_servicios (reserva_id, servicio_id) VALUES (?, ?)");
            $result = $stmt->execute([$reservaId, $datos['servicio_id']]);

            if (!$result) {
                throw new Exception("Error al asociar el servicio con la reserva");
            }

            $this->db->commit();
            return $reservaId;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw new Exception("Error al crear la reserva: " . $e->getMessage());
        }
    }

    /**
     * Valida los datos de una reserva. Lanza excepción si hay error.
     * Puede ser usada desde el controlador o internamente.
     */
    public function validarDatosReserva($datos) {
        $camposRequeridos = ['cliente_id', 'servicio_id', 'fecha', 'hora_inicio', 'precio'];
        
        foreach ($camposRequeridos as $campo) {
            if (!isset($datos[$campo]) || $datos[$campo] === '') {
                throw new Exception("El campo {$campo} es requerido");
            }
        }

        // Validar fecha
        if (!DateTime::createFromFormat('Y-m-d', $datos['fecha'])) {
            throw new Exception("Formato de fecha inválido");
        }

        // Validar que la fecha no sea pasada
        if ($datos['fecha'] < date('Y-m-d')) {
            throw new Exception("No se pueden crear reservas para fechas pasadas");
        }

        // Validar hora
        if (!DateTime::createFromFormat('H:i:s', $datos['hora_inicio']) && 
            !DateTime::createFromFormat('H:i', $datos['hora_inicio'])) {
            throw new Exception("Formato de hora inválido");
        }

        // Validar precio
        if (!is_numeric($datos['precio']) || $datos['precio'] <= 0) {
            throw new Exception("El precio debe ser un número mayor a 0");
        }
    }

    private function generarCodigoReserva() {
        do {
            $codigo = 'MENSPIRE-' . date('Y') . '-' . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Verificar que el código no exista
            $stmt = $this->db->prepare("SELECT id FROM reservas WHERE codigo_reserva = ?");
            $stmt->execute([$codigo]);
            $existe = $stmt->fetch();
            
        } while ($existe);
        
        return $codigo;
    }

    public function verificarDisponibilidad($fecha, $horaInicio, $barberoId = null) {
        $sql = "
            SELECT COUNT(*) as total
            FROM reservas
            WHERE fecha = ? 
            AND hora_inicio = ?
            AND estado != 'cancelada'
        ";
        $params = [$fecha, $horaInicio];

        if ($barberoId) {
            $sql .= " AND barbero_id = ?";
            $params[] = $barberoId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return $result['total'] == 0;
    }

    public function obtenerHorariosDisponibles($fecha, $barberoId = null) {
        // Obtener horarios de la tabla horarios
        $stmt = $this->db->prepare("SELECT hora_inicio, hora_fin FROM horarios WHERE activo = 1 ORDER BY hora_inicio");
        $stmt->execute();
        $horariosBase = $stmt->fetchAll();

        $horarios = [];
        
        foreach ($horariosBase as $horarioBase) {
            // Verificar disponibilidad para cada horario
            $disponible = $this->verificarDisponibilidad($fecha, $horarioBase['hora_inicio'], $barberoId);
            
            $horarios[] = [
                'hora_inicio' => $horarioBase['hora_inicio'],
                'hora_fin' => $horarioBase['hora_fin'],
                'disponible' => $disponible
            ];
        }

        return $horarios;
    }

    public function obtenerReserva($id) {
        $stmt = $this->db->prepare("
            SELECT r.*, 
                   c.nombre as cliente_nombre, c.email as cliente_email, c.telefono as cliente_telefono,
                   s.nombre as servicio_nombre, s.duracion as servicio_duracion, s.precio as servicio_precio,
                   b.nombre as barbero_nombre
            FROM reservas r
            JOIN clientes c ON r.cliente_id = c.id
            JOIN reservas_servicios rs ON r.id = rs.reserva_id
            JOIN servicios s ON rs.servicio_id = s.id
            LEFT JOIN barberos b ON r.barbero_id = b.id
            WHERE r.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function actualizarEstadoReserva($id, $estado) {
        $stmt = $this->db->prepare("
            UPDATE reservas 
            SET estado = ?, updated_at = NOW()
            WHERE id = ?
        ");
        return $stmt->execute([$estado, $id]);
    }

    public function obtenerReservasPorFecha($fecha) {
        $stmt = $this->db->prepare("
            SELECT r.*, 
                   c.nombre as cliente_nombre,
                   s.nombre as servicio_nombre,
                   b.nombre as barbero_nombre
            FROM reservas r
            JOIN clientes c ON r.cliente_id = c.id
            JOIN servicios s ON r.servicio_id = s.id
            LEFT JOIN barberos b ON r.barbero_id = b.id
            WHERE r.fecha = ?
            ORDER BY r.hora_inicio ASC
        ");
        $stmt->execute([$fecha]);
        return $stmt->fetchAll();
    }
} 