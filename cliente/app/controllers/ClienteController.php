<?php
class ClienteController
{
    private $clienteModel;
    private $reservaModel;

    public function __construct()
    {
        $this->clienteModel = new Cliente();
        $this->reservaModel = new Reserva();
    }

    public function index()
    {
        // Obtener datos necesarios para la vista
        $servicios = $this->obtenerServicios();
        $promociones = $this->obtenerPromociones();
        $barberos = $this->obtenerBarberos();
        $bannerImages = $this->obtenerBannerImages();

        // Cargar la vista
        require_once VIEWS_PATH . '/cliente/index.php';
    }

    public function reservar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            header('Content-Type: application/json');

            try {

                $nombre = trim($_POST['name'] ?? '');
                if (empty($nombre)) {
                    throw new Exception("El nombre es obligatorio.");
                }
                if (!preg_match('/^([A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)(\s[A-ZÁÉÍÓÚÑ][a-záéíóúñ]+)*$/u', $nombre)) {
                    throw new Exception('El nombre solo puede contener letras y espacios, y debe tener al menos 2 caracteres. Además de que cada palabra debe empezar con mayúsculas');
                }
                // 2. Validar email
                $email = trim($_POST['email'] ?? '');
                if (!preg_match('/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/', $email)) {
                    throw new Exception('El formato del correo electrónico no es válido.');
                }

                // 3. Validar teléfono
                $telefono = trim($_POST['phone'] ?? '');
                if (preg_match('/^\+51/', $telefono)) {
                    // Perú
                    if (!preg_match('/^\+51\d{9}$/', preg_replace('/[^\d+]/', '', $telefono))) {
                        throw new Exception('En Perú, el número debe tener 9 dígitos después del código +51.');
                    }
                } else if (!preg_match('/^\+[1-9]\d{0,2}([-\s]?\d){7,14}$/', $telefono)) {
                    throw new Exception('El número de teléfono no es válido. Debe incluir el código de país seguido del número (ejemplo: +52 55 1432 5528 o +51 927 206 621).');
                }

                // 4. Validar servicio
                if (empty($_POST['service_id']) || !is_numeric($_POST['service_id'])) {
                    throw new Exception("Debes seleccionar un servicio válido.");
                }

                // 5. Validar fecha
                if (empty($_POST['fecha'])) {
                    throw new Exception("Debes seleccionar una fecha.");
                }
                if ($_POST['fecha'] < date('Y-m-d')) {
                    throw new Exception("La fecha no puede ser anterior a hoy.");
                }

                // 6. Validar hora
                if (empty($_POST['hora_inicio'])) {
                    throw new Exception("Debes seleccionar una hora.");
                }

                // 7. Validar precio
                if (empty($_POST['precio']) || !is_numeric($_POST['precio']) || $_POST['precio'] <= 0) {
                    throw new Exception("El precio recibido no es válido.");
                }

                // Preparar datos de la reserva
                $datosReserva = [
                    'cliente_id' => 0,
                    'servicio_id' => (int) $_POST['service_id'],
                    'barbero_id' => !empty($_POST['barbero_id']) ? (int) $_POST['barbero_id'] : null,
                    'fecha' => $_POST['fecha'],
                    'hora_inicio' => $_POST['hora_inicio'],
                    'precio' => (float) $_POST['precio'],
                    'notas' => !empty($_POST['notas']) ? $_POST['notas'] : null
                ];
                // Validar datos del formulario DESPUÉS de preparar la estructura
                $this->reservaModel->validarDatosReserva($datosReserva);

                // Guardar o Actualizar cliente
                $clienteId = $this->gestionarCliente($_POST);
                $datosReserva['cliente_id'] = $clienteId;

                // Crear la reserva 
                $reservaId = $this->reservaModel->crearReserva($datosReserva);

                // Obtener los datos completos de la reserva creada
                $reservaCompleta = $this->obtenerDatosReservaCompleta($reservaId);

                // Enviar respuesta exitosa
                echo json_encode([
                    'success' => true,
                    'message' => 'Reserva creada exitosamente',
                    'reserva_id' => $reservaId,
                    'codigo_reserva' => $reservaCompleta['codigo_reserva'],
                    'datos_reserva' => $reservaCompleta
                ]);
            } catch (Exception $e) {
                // Log del error para debugging
                error_log("Error en reservar(): " . $e->getMessage());
                error_log("POST data: " . print_r($_POST, true));

                http_response_code(400);
                echo json_encode([
                    'success' => false,
                    'error' => $e->getMessage(),
                    'trace' => (defined('APP_DEBUG') && APP_DEBUG) ? $e->getTraceAsString() : null
                ]);
            }
        } else {
            // Mostrar formulario de reserva
            $servicios = $this->obtenerServicios();
            $barberos = $this->obtenerBarberos();
            require_once VIEWS_PATH . '/cliente/reservar.php';
        }
    }

    private function gestionarCliente($datos)
    {
        // Si el usuario está logueado y se envía cliente_id, usarlo directamente
        if (isset($datos['cliente_id']) && is_numeric($datos['cliente_id'])) {
            return (int) $datos['cliente_id'];
        }
        try {
            // Primero verificar si existe un cliente exacto (email, nombre y teléfono)
            $clienteExacto = $this->clienteModel->verificarClienteExistente(
                $datos['email'],
                $datos['name'],
                $datos['phone']
            );
            if ($clienteExacto) {
                // Cliente exacto encontrado, usar este
                return $clienteExacto['id'];
            }
            // Verificar si existe cliente con el mismo email pero datos diferentes
            $clientePorEmail = $this->clienteModel->buscarClientePorEmail($datos['email']);
            if ($clientePorEmail) {
                // Si el nombre o teléfono son diferentes, crear un nuevo cliente
                if (
                    $clientePorEmail['nombre'] !== $datos['name'] ||
                    $clientePorEmail['telefono'] !== $datos['phone']
                ) {
                    // Crear nuevo cliente con datos actualizados
                    $nuevoClienteId = $this->clienteModel->crearCliente([
                        'nombre' => $datos['name'],
                        'email' => $datos['email'],
                        'telefono' => $datos['phone']
                    ]);
                    if (!$nuevoClienteId) {
                        throw new Exception("Error al crear nuevo cliente");
                    }
                    return $nuevoClienteId;
                } else {
                    // Datos iguales, usar cliente existente
                    return $clientePorEmail['id'];
                }
            } else {
                // No existe cliente con este email, crear nuevo
                $nuevoClienteId = $this->clienteModel->crearCliente([
                    'nombre' => $datos['name'],
                    'email' => $datos['email'],
                    'telefono' => $datos['phone']
                ]);
                if (!$nuevoClienteId) {
                    throw new Exception("Error al crear cliente");
                }
                return $nuevoClienteId;
            }
        } catch (Exception $e) {
            throw new Exception("Error en gestión de cliente: " . $e->getMessage());
        }
    }

    private function obtenerDatosReservaCompleta($reservaId)
    {
        // Usar el método del modelo Reserva que ya tiene la consulta correcta
        return $this->reservaModel->obtenerReserva($reservaId);
    }

    private function obtenerServicios()
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM servicios WHERE activo = 1 ORDER BY nombre");
        return $stmt->fetchAll();
    }

    private function obtenerPromociones()
    {
        $db = Database::getInstance()->getConnection();
        // Consulta temporal para debug - obtener todas las promociones activas
        $stmt = $db->query("
            SELECT *, 
                   CASE 
                       WHEN fecha_inicio <= CURDATE() AND fecha_fin >= CURDATE() THEN 'vigente'
                       WHEN fecha_inicio > CURDATE() THEN 'futura'
                       ELSE 'expirada'
                   END as estado_fecha
            FROM promociones 
            WHERE activa = 1
            ORDER BY fecha_inicio DESC
        ");
        $promociones = $stmt->fetchAll();

        // Debug: Log de promociones encontradas
        error_log("Promociones encontradas: " . count($promociones));
        foreach ($promociones as $promo) {
            error_log("Promoción ID: {$promo['id']}, Título: {$promo['titulo']}, Estado: {$promo['estado_fecha']}, Fecha inicio: {$promo['fecha_inicio']}, Fecha fin: {$promo['fecha_fin']}");
        }

        return $promociones;
    }

    private function obtenerBarberos()
    {
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM barberos WHERE activo = 1 ORDER BY nombre");
        return $stmt->fetchAll();
    }

    private function obtenerBannerImages()
    {
        return [
            "https://images.unsplash.com/photo-1592647420148-bfcc177e2117?q=80&w=2039&auto=format&fit=crop",
            "https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=2070&auto=format&fit=crop",
            "https://plus.unsplash.com/premium_photo-1677444546743-df9417435451?q=80&w=2071&auto=format&fit=crop",
            "https://images.unsplash.com/photo-1496181832051-69dcf27fc27d?q=80&w=1931&auto=format&fit=crop"
        ];
    }
}